<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\ClientLogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class LogoIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-08 Skenario 1:
     * Admin mengunggah logo perusahaan dan
     * logo tampil pada halaman utama.
     */
    public function test_admin_mengunggah_logo_dan_tampil_di_halaman_utama(): void
    {
        Storage::fake('public');

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminlogo@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        // Admin mengunggah logo
        $response = $this->from('/admin/client-logos')
            ->post(route('admin.client-logos.store'), [
                'company_name' => 'PT Pengujian',
                'logo_image_path' => UploadedFile::fake()->image('logo.png'),
            ]);

        // Memastikan upload berhasil
        $response->assertRedirect('/admin/client-logos');
        $response->assertSessionHas('success');

        // Memastikan data tersimpan
        $logo = ClientLogo::where(
            'company_name',
            'PT Pengujian'
        )->first();

        $this->assertNotNull($logo);

        // Memastikan file tersimpan di disk public
        Storage::disk('public')->assertExists(
            $logo->logo_image_path
        );

        // Membuka halaman utama
        $halamanUtama = $this->get('/');

        $halamanUtama->assertStatus(200);

        // Memastikan nama perusahaan tampil
        $halamanUtama->assertSee('PT Pengujian');
    }

    /**
     * IT-08 Skenario 2:
     * Admin menghapus logo perusahaan.
     */
    public function test_admin_menghapus_logo_dan_tidak_tampil_di_halaman_utama(): void
    {
        Storage::fake('local');

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminhapuslogo@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        // Menyiapkan file pada disk local
        // sesuai perilaku method destroy() controller
        $path = 'logos/logo.png';

        Storage::disk('local')->put(
            $path,
            'file-logo-pengujian'
        );

        // Membuat data logo
        $logo = ClientLogo::create([
            'company_name' => 'PT Pengujian',
            'logo_image_path' => $path,
        ]);

        // Admin menghapus logo
        $response = $this->from('/admin/client-logos')
            ->delete(
                route('admin.client-logos.destroy', $logo->id)
            );

        // Memastikan proses hapus berhasil
        $response->assertRedirect('/admin/client-logos');
        $response->assertSessionHas('success');

        // Memastikan data terhapus dari database
        $this->assertDatabaseMissing('client_logos', [
            'id' => $logo->id,
        ]);

        // Memastikan file terhapus dari disk local
        Storage::disk('local')->assertMissing($path);

        // Membuka halaman utama
        $halamanUtama = $this->get('/');

        $halamanUtama->assertStatus(200);

        // Memastikan nama perusahaan tidak tampil
        $halamanUtama->assertDontSee('PT Pengujian');
    }
}
