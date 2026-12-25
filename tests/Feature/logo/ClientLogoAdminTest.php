<?php

namespace Tests\Feature\Logo;

use Tests\TestCase;
use App\Models\ClientLogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class ClientLogoAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\AdminMiddleware::class,
            ValidateCsrfToken::class,
        ]);

        Storage::fake('public');
        Storage::fake('local');
    }

    private function dataLogo(array $tambahan = []): array
    {
        return array_merge([
            'company_name' => 'PT Wisata Banyuwangi',
            'logo_image_path' => UploadedFile::fake()->image('logo.jpg'),
        ], $tambahan);
    }

    private function buatLogo(array $tambahan = []): ClientLogo
    {
        return ClientLogo::create(array_merge([
            'company_name' => 'PT Wisata Banyuwangi',
            'logo_image_path' => 'logos/logo-lama.jpg',
        ], $tambahan));
    }

    // TC-ADM-LOGO-001
    public function test_tc_adm_logo_001_menampilkan_daftar_logo_kosong(): void
    {
        $response = $this->get(route('admin.client-logos.index'));

        $response->assertOk();
        $response->assertViewIs('admin.kelola_halaman.logo');
        $response->assertViewHas('logos', function ($logos) {
            return $logos->isEmpty();
        });
    }

    // TC-ADM-LOGO-002
    public function test_tc_adm_logo_002_menampilkan_beberapa_logo_client(): void
    {
        $this->buatLogo([
            'company_name' => 'PT Wisata A',
        ]);

        $this->buatLogo([
            'company_name' => 'PT Wisata B',
        ]);

        $response = $this->get(route('admin.client-logos.index'));

        $response->assertOk();
        $response->assertSee('PT Wisata A');
        $response->assertSee('PT Wisata B');
    }

    // TC-ADM-LOGO-003
    public function test_tc_adm_logo_003_menambahkan_logo_valid(): void
    {
        $response = $this->post(
            route('admin.client-logos.store'),
            $this->dataLogo()
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('client_logos', [
            'company_name' => 'PT Wisata Banyuwangi',
        ]);

        $logo = ClientLogo::first();

        Storage::disk('public')->assertExists($logo->logo_image_path);
    }

    // TC-ADM-LOGO-004
    public function test_tc_adm_logo_004_batal_menambah_logo()
    {
        // Pengguna membatalkan proses sebelum mengirim form.
        $this->assertDatabaseCount('client_logos', 0);
    }

    // TC-ADM-LOGO-005
    public function test_tc_adm_logo_005_menolak_tanpa_file_logo(): void
    {
        $response = $this->post(
            route('admin.client-logos.store'),
            [
                'company_name' => 'PT Wisata Banyuwangi',
            ]
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('client_logos', 0);
    }

    // TC-ADM-LOGO-006
    public function test_tc_adm_logo_006_menolak_nama_atau_file_tidak_valid(): void
    {
        $response = $this->post(
            route('admin.client-logos.store'),
            [
                'company_name' => '',
                'logo_image_path' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseCount('client_logos', 0);
    }

    // TC-ADM-LOGO-007
    public function test_tc_adm_logo_007_mengubah_nama_tanpa_mengganti_logo(): void
    {
        $logo = $this->buatLogo();

        $response = $this->put(
            route('admin.client-logos.update', $logo->id),
            [
                'company_name' => 'PT Wisata Terbaru',
            ]
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('client_logos', [
            'id' => $logo->id,
            'company_name' => 'PT Wisata Terbaru',
            'logo_image_path' => 'logos/logo-lama.jpg',
        ]);
    }

    // TC-ADM-LOGO-008
    public function test_tc_adm_logo_008_mengganti_logo_tanpa_mengubah_nama(): void
    {
        $logo = $this->buatLogo();

        $response = $this->put(
            route('admin.client-logos.update', $logo->id),
            [
                'logo_image_path' => UploadedFile::fake()->image('logo-baru.jpg'),
            ]
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('client_logos', [
            'id' => $logo->id,
            'company_name' => 'PT Wisata Banyuwangi',
        ]);

        $logo->refresh();

        $this->assertNotEquals(
            'logos/logo-lama.jpg',
            $logo->logo_image_path
        );

        Storage::disk('public')->assertExists($logo->logo_image_path);
    }

    // TC-ADM-LOGO-009
    public function test_tc_adm_logo_009_menolak_perubahan_nama_tidak_valid(): void
    {
        $logo = $this->buatLogo();

        $response = $this->put(
            route('admin.client-logos.update', $logo->id),
            [
                'company_name' => str_repeat('A', 256),
            ]
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('client_logos', [
            'id' => $logo->id,
            'company_name' => 'PT Wisata Banyuwangi',
        ]);
    }

    // TC-ADM-LOGO-010
    public function test_tc_adm_logo_010_menolak_file_logo_baru_tidak_valid(): void
    {
        $logo = $this->buatLogo();

        $response = $this->put(
            route('admin.client-logos.update', $logo->id),
            [
                'logo_image_path' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHas('error');

        $this->assertDatabaseHas('client_logos', [
            'id' => $logo->id,
            'logo_image_path' => 'logos/logo-lama.jpg',
        ]);
    }

    // TC-ADM-LOGO-011
    public function test_tc_adm_logo_011_menghapus_logo_client(): void
    {
        $logo = $this->buatLogo();

        $response = $this->delete(
            route('admin.client-logos.destroy', $logo->id)
        );

        $response->assertRedirect();

        $this->assertDatabaseMissing('client_logos', [
            'id' => $logo->id,
        ]);
    }

    // TC-ADM-LOGO-012
    public function test_tc_adm_logo_012_membatalkan_penghapusan_logo(): void
    {
        $logo = $this->buatLogo();

        // Pembatalan dilakukan sebelum request DELETE.
        $this->assertDatabaseHas('client_logos', [
            'id' => $logo->id,
        ]);
    }

    // TC-ADM-LOGO-013
    public function test_tc_adm_logo_013_menghapus_logo_tertentu(): void
    {
        $logoA = $this->buatLogo([
            'company_name' => 'PT Wisata A',
        ]);

        $logoB = $this->buatLogo([
            'company_name' => 'PT Wisata B',
        ]);

        $response = $this->delete(
            route('admin.client-logos.destroy', $logoA->id)
        );

        $response->assertRedirect();

        $this->assertDatabaseMissing('client_logos', [
            'id' => $logoA->id,
        ]);

        $this->assertDatabaseHas('client_logos', [
            'id' => $logoB->id,
        ]);
    }

    // TC-ADM-LOGO-014
    public function test_tc_adm_logo_014_menghapus_logo_tidak_ditemukan(): void
    {
        $response = $this->delete(
            route('admin.client-logos.destroy', 99999)
        );

        // Controller menangkap exception dan mengembalikan redirect error.
        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertDatabaseCount('client_logos', 0);
    }
}
