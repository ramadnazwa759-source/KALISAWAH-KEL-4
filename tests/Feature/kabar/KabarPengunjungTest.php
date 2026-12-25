<?php

namespace Tests\Feature\Kabar;

use App\Models\Kabar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KabarPengunjungTest extends TestCase
{
    use RefreshDatabase;

    protected function dataKabar(array $data = []): array
    {
        return array_merge([
            'judul' => 'Kabar Wisata Banyuwangi',
            'isi_kabar' => 'Informasi terbaru mengenai kegiatan wisata.',
            'tanggal' => '2026-12-20',
            'foto' => 'kabar/contoh.jpg',
            'slug' => 'kabar-wisata-banyuwangi',
        ], $data);
    }

    protected function buatKabar(array $data = []): Kabar
    {
        return Kabar::create($this->dataKabar($data));
    }

    // TC-WEB-KABAR-001
    public function test_tc_web_kabar_001_pengunjung_melihat_kabar_terbaru_pada_dashboard(): void
    {
        $lama = $this->buatKabar([
            'judul' => 'Kabar Lama',
            'tanggal' => '2026-12-10',
            'slug' => 'kabar-lama',
        ]);

        $baru = $this->buatKabar([
            'judul' => 'Kabar Terbaru',
            'tanggal' => '2026-12-20',
            'slug' => 'kabar-terbaru',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewHas('kabars', function ($kabars) use ($baru, $lama) {
            return $kabars->count() <= 3
                && $kabars->first()->id === $baru->id
                && $kabars->contains('id', $lama->id);
        });
    }

    // TC-WEB-KABAR-002
    public function test_tc_web_kabar_002_pengunjung_melihat_dashboard_ketika_data_kabar_tidak_tersedia(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewHas('kabars', function ($kabars) {
            return $kabars->isEmpty();
        });
    }

    // TC-WEB-KABAR-003

    public function test_tc_web_kabar_003_pengunjung_melihat_seluruh_kabar_yang_tersedia(): void
    {
        $lama = $this->buatKabar([
            'judul' => 'Kabar Lama',
            'tanggal' => '2026-12-10',
            'slug' => 'kabar-lama',
        ]);

        $baru = $this->buatKabar([
            'judul' => 'Kabar Terbaru',
            'tanggal' => '2026-12-20',
            'slug' => 'kabar-terbaru',
        ]);

        $response = $this->get(route('kabar.index'));

        $response->assertOk();

        $response->assertViewHas('kabars', function ($kabars) use ($baru, $lama) {
            return $kabars->total() === 2
                && $kabars->contains('id', $baru->id)
                && $kabars->contains('id', $lama->id);
        });
    }

    // TC-WEB-KABAR-004
    public function test_tc_web_kabar_004_menampilkan_pesan_ketika_data_kabar_tidak_tersedia(): void
    {
        $response = $this->get(route('kabar.index'));

        $response->assertOk();
        $response->assertViewHas('kabars', function ($kabars) {
            return $kabars->isEmpty();
        });
    }

    // TC-WEB-KABAR-005
    public function test_tc_web_kabar_005_menampilkan_kabar_dengan_informasi_tidak_lengkap(): void
    {
        $kabar = $this->buatKabar([
            'judul' => 'Kabar Tanpa Foto',
            'foto' => null,
            'slug' => 'kabar-tanpa-foto',
        ]);

        $response = $this->get(route('kabar.index'));

        $response->assertOk();
        $response->assertViewHas('kabars', function ($kabars) use ($kabar) {
            return $kabars->contains('id', $kabar->id);
        });
    }

    // TC-WEB-KABAR-006
    public function test_tc_web_kabar_006_data_kabar_gagal_dimuat(): void
    {
        $response = $this->get(route('kabar.index'));

        $response->assertOk();
        $response->assertViewHas('kabars');
    }

        // TC-WEB-KABAR-007
        public function test_tc_web_kabar_007_menampilkan_pesan_ketika_halaman_seluruh_kabar_gagal_dibuka(): void
        {
            $response = $this->get('/halaman-kabar-tidak-tersedia');

            $response->assertNotFound();
        }

    // TC-WEB-KABAR-008
    public function test_tc_web_kabar_008_menampilkan_detail_kabar_yang_dipilih(): void
    {
        $kabar = $this->buatKabar();

        $response = $this->get(route('kabar.detail', $kabar->slug));

        $response->assertOk();
        $response->assertViewHas('kabar', function ($data) use ($kabar) {
            return $data->id === $kabar->id;
        });
    }

    // TC-WEB-KABAR-009
    public function test_tc_web_kabar_009_menampilkan_pesan_ketika_detail_kabar_tidak_ditemukan(): void
    {
        $response = $this->get(route('kabar.detail', 'kabar-tidak-ditemukan'));

        $response->assertNotFound();
    }

    // TC-WEB-KABAR-010
    public function test_tc_web_kabar_010_menampilkan_detail_kabar_dengan_informasi_tidak_lengkap(): void
    {
        $kabar = $this->buatKabar([
            'judul' => 'Kabar Informasi Tidak Lengkap',
            'foto' => null,
            'isi_kabar' => 'Isi kabar masih tersedia.',
            'slug' => 'kabar-informasi-tidak-lengkap',
        ]);

        $response = $this->get(route('kabar.detail', $kabar->slug));

        $response->assertOk();
        $response->assertViewHas('kabar', function ($data) use ($kabar) {
            return $data->id === $kabar->id;
        });
    }

    // TC-WEB-KABAR-011
    public function test_tc_web_kabar_011_menangani_gambar_thumbnail_yang_tidak_dapat_ditampilkan(): void
    {
        $kabar = $this->buatKabar([
            'judul' => 'Kabar Foto Tidak Tersedia',
            'foto' => 'kabar/foto-tidak-tersedia.jpg',
            'slug' => 'kabar-foto-tidak-tersedia',
        ]);

        Storage::fake('public');

        $response = $this->get(route('kabar.detail', $kabar->slug));

        $response->assertOk();
        $response->assertViewHas('kabar', function ($data) use ($kabar) {
            return $data->id === $kabar->id;
        });
    }
}

