<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\KategoriPaket;
use App\Models\PaketWisata;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaketWisataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * Membuat data kategori untuk kebutuhan pengujian.
     */
    private function buatKategori(): KategoriPaket
    {
        return KategoriPaket::create([
            'nama_kategori' => 'Paket Adventure',
            'slug' => 'paket-adventure',
            'deskripsi' => 'Kategori wisata petualangan',
            'tagline' => 'Petualangan Menanti',
        ]);
    }

    /**
     * Membuat data paket wisata untuk kebutuhan pengujian.
     */
    private function buatPaket($kategori, $nama, $status = 'Aktif'): PaketWisata
    {
        return PaketWisata::create([
            'kategori_paket_id' => $kategori->id,
            'nama_paket' => $nama,
            'deskripsi' => 'Paket wisata untuk pengunjung',
            'harga' => 150000,
            'kapasitas' => 10,
            'durasi' => '2 Jam',
            'status' => $status,
            'gambar' => null,
        ]);
    }

    /**
     * TC-WEB-PAKET-001
     * Menampilkan kategori paket wisata dan navigasi ke daftar paket.
     */
    public function test_tc_web_paket_001_kategori_paket_tampil_dan_dapat_dipilih(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->get(route('landing-page.home'));

        $response->assertOk();
        $response->assertSee('Paket Adventure');
        $response->assertSee(route('kategori.detail', [
            'slug' => $kategori->slug,
        ]));
    }

    /**
     * TC-WEB-PAKET-002
     * Halaman utama tetap dapat dibuka ketika kategori kosong.
     */
    public function test_tc_web_paket_002_kategori_paket_kosong(): void
    {
        $response = $this->get(route('landing-page.home'));

        $response->assertOk();
        $response->assertSee(
            'Belum ada kategori paket aktif saat ini.'
        );
    }

    /**
     * TC-WEB-PAKET-003
     * Menguji kegagalan pemuatan kategori paket wisata.
     */
    public function test_tc_web_paket_003_gagal_memuat_kategori_paket(): void
    {
        $this->markTestSkipped(
            'Belum dapat diuji sebagai pesan error karena ProfilWisataController belum memiliki penanganan kegagalan pemuatan kategori.'
        );
    }

    /**
     * TC-WEB-PAKET-004
     * Menampilkan paket wisata aktif berdasarkan kategori.
     */
    public function test_tc_web_paket_004_menampilkan_paket_aktif_berdasarkan_kategori(): void
    {
        $kategori = $this->buatKategori();

        $paketAktif = $this->buatPaket(
            $kategori,
            'Paket Rafting',
            'Aktif'
        );

        $this->buatPaket(
            $kategori,
            'Paket Nonaktif',
            'Nonaktif'
        );

        $response = $this->get(
            route('kategori.detail', [
                'slug' => $kategori->slug,
            ])
        );

        $response->assertOk();

        // Memastikan informasi paket aktif ditampilkan.
        $response->assertSee('Paket Rafting');
        $response->assertSee('150.000');
        $response->assertSee('2 Jam');
        $response->assertSee('10 Orang');
        $response->assertSee('Paket wisata untuk pengunjung');

        // Memastikan paket nonaktif tidak ditampilkan.
        $response->assertDontSee('Paket Nonaktif');
    }

    /**
     * TC-WEB-PAKET-005
     * Menampilkan pesan ketika paket pada kategori tidak tersedia.
     */
    public function test_tc_web_paket_005_paket_wisata_tidak_tersedia(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->get(
            route('kategori.detail', [
                'slug' => $kategori->slug,
            ])
        );

        $response->assertOk();

        $response->assertSee(
            'Belum ada paket tersedia untuk kategori ini.'
        );
    }

    /**
     * TC-WEB-PAKET-006
     * Menguji kegagalan pemuatan daftar paket wisata.
     */
    public function test_tc_web_paket_006_gagal_memuat_daftar_paket(): void
    {
        $this->markTestSkipped(
            'Belum dapat diuji sebagai pesan error karena ProfilWisataController belum memiliki penanganan kegagalan pemuatan paket.'
        );
    }
}
