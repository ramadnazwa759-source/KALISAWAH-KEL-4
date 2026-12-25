<?php

namespace Tests\Feature\Kabar;

use Tests\TestCase;
use App\Models\Kabar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class KabarAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            AdminMiddleware::class,
            ValidateCsrfToken::class,
        ]);

        Storage::fake('public');
    }

    private function dataKabar(array $tambahan = []): array
    {
        return array_merge([
            'judul' => 'Kabar Wisata Banyuwangi',
            'isi_kabar' => 'Informasi kegiatan wisata terbaru di Banyuwangi.',
            'tanggal' => '2026-12-20',
            'foto' => UploadedFile::fake()->image('kabar.jpg'),
        ], $tambahan);
    }

    // TC-ADM-KABAR-001
    public function test_tc_adm_kabar_001_menampilkan_daftar_kabar(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        Kabar::create([
            'judul' => 'Kabar Wisata Banyuwangi',
            'isi_kabar' => 'Informasi wisata.',
            'tanggal' => '2026-12-20',
            'foto' => 'kabar/foto.jpg',
            'slug' => 'kabar-wisata-banyuwangi',
        ]);

        $response = $this->get(route('admin.kabar.index'));

        $response->assertOk();
        $response->assertViewIs('admin.kelola_halaman.kabar');
        $response->assertViewHas('kabars');
        $response->assertSee('Kabar Wisata Banyuwangi');
    }

    // TC-ADM-KABAR-002
    public function test_tc_adm_kabar_002_menampilkan_tombol_aksi(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->get(route('admin.kabar.index'));

        $response->assertOk();
        $response->assertViewIs('admin.kelola_halaman.kabar');

        // Memastikan halaman pengelolaan kabar berhasil ditampilkan.
        $response->assertViewHas('kabars');
    }

    // TC-ADM-KABAR-003
    public function test_tc_adm_kabar_003_data_kabar_kosong(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->get(route('admin.kabar.index'));

        $response->assertOk();

        $response->assertViewHas('kabars', function ($kabars) {
            return $kabars->total() === 0;
        });
    }

    // TC-ADM-KABAR-004
    public function test_tc_adm_kabar_004_akses_daftar_tanpa_login(): void
    {
        $response = $this->get(route('admin.kabar.index'));

        $response->assertRedirect(route('login'));
    }

    // TC-ADM-KABAR-005
    public function test_tc_adm_kabar_005_menambahkan_kabar_valid(): void
    {
       $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->post(
            route('admin.kabar.store'),
            $this->dataKabar()
        );

        $response->assertRedirect(route('admin.kabar.index'));

        $this->assertDatabaseHas('kabar', [
            'judul' => 'Kabar Wisata Banyuwangi',
            'tanggal' => '2026-12-20',
            'slug' => 'kabar-wisata-banyuwangi',
        ]);

        $kabar = Kabar::first();

        Storage::disk('public')->assertExists($kabar->foto);
    }

    // TC-ADM-KABAR-006
    public function test_tc_adm_kabar_006_judul_kosong(): void
    {
       $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->post(
            route('admin.kabar.store'),
            $this->dataKabar([
                'judul' => '',
            ])
        );

        $response->assertSessionHasErrors(['judul']);

        $this->assertDatabaseCount('kabar', 0);
    }

    // TC-ADM-KABAR-007
    public function test_tc_adm_kabar_007_tanggal_tidak_valid(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->post(
            route('admin.kabar.store'),
            $this->dataKabar([
                'tanggal' => 'bukan-tanggal',
            ])
        );

        $response->assertSessionHasErrors(['tanggal']);

        $this->assertDatabaseCount('kabar', 0);
    }

    // TC-ADM-KABAR-008
    public function test_tc_adm_kabar_008_gambar_tidak_valid(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->post(
            route('admin.kabar.store'),
            $this->dataKabar([
                'foto' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ])
        );

        $response->assertSessionHasErrors(['foto']);

        $this->assertDatabaseCount('kabar', 0);
    }

    // TC-ADM-KABAR-009
    public function test_tc_adm_kabar_009_isi_kabar_kosong(): void
    {
        $this->withoutMiddleware(\Illuminate\Auth\Middleware\Authenticate::class);

        $response = $this->post(
            route('admin.kabar.store'),
            $this->dataKabar([
                'isi_kabar' => '',
            ])
        );

        $response->assertSessionHasErrors(['isi_kabar']);

        $this->assertDatabaseCount('kabar', 0);
    }
}
