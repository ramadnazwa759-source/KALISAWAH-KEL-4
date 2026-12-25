<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Models\User;
use App\Models\LandingSetting;

class HeroSectionTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): void
    {
        // Membuat akun admin tanpa menggunakan created_at dan updated_at.
        $id = DB::table('users')->insertGetId([
            'name' => 'Admin Testing',
            'email' => 'admin_testing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ], 'id_user');

        $admin = User::findOrFail($id);

        $this->actingAs($admin);
    }

    private function buatSettingHero(array $data = []): LandingSetting
    {
        return LandingSetting::create(array_merge([
            'hero_title' => 'Judul Hero Lama',
            'hero_subtitle' => 'Subjudul Hero Lama',
            'hero_image_path' => null,
            'hero_image_path_2' => null,
            'hero_image_path_3' => null,
        ], $data));
    }

    // TC-ADM-HERO-002
    // Menampilkan judul dan subjudul Hero Section.
    public function test_tc_adm_hero_002_menampilkan_judul_dan_subjudul_hero(): void
    {
        $this->loginAdmin();

        $this->buatSettingHero([
            'hero_title' => 'Jelajahi Petualangan Kalisawah',
            'hero_subtitle' => 'Nikmati pengalaman wisata alam.',
        ]);

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();
        $response->assertSee('Jelajahi Petualangan Kalisawah');
        $response->assertSee('Nikmati pengalaman wisata alam.');
    }

    // TC-ADM-HERO-003
    // Menampilkan tiga slot gambar slider Hero Section.
    public function test_tc_adm_hero_003_menampilkan_tiga_slot_gambar_slider(): void
    {
        $this->loginAdmin();

        $this->buatSettingHero();

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();
        $response->assertSee('hero_image');
        $response->assertSee('hero_image_2');
        $response->assertSee('hero_image_3');
    }

    // TC-ADM-HERO-004
    // Menampilkan halaman ketika konfigurasi Hero belum tersedia.
    public function test_tc_adm_hero_004_konfigurasi_hero_belum_tersedia(): void
    {
        $this->loginAdmin();

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();
        $this->assertDatabaseCount('landing_settings', 0);
    }

    // TC-ADM-HERO-005
    // Menampilkan konfigurasi ketika beberapa kolom kosong.
    public function test_tc_adm_hero_005_menampilkan_konfigurasi_dengan_kolom_kosong(): void
    {
        $this->loginAdmin();

        $this->buatSettingHero([
            'hero_title' => 'Judul Hero Sebagian',
            'hero_subtitle' => null,
            'hero_image_path' => null,
            'hero_image_path_2' => null,
            'hero_image_path_3' => null,
        ]);

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();
        $response->assertSee('Judul Hero Sebagian');
    }

    // TC-ADM-HERO-006
    // Menampilkan placeholder ketika salah satu gambar slider tidak tersedia.
    public function test_tc_adm_hero_006_gambar_slider_kedua_tidak_tersedia(): void
    {
        $this->loginAdmin();

        $this->buatSettingHero([
            'hero_image_path' => 'landing/hero-1.jpg',
            'hero_image_path_2' => null,
            'hero_image_path_3' => 'landing/hero-3.jpg',
        ]);

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();
        $response->assertSee('Belum+Ada+Gambar+2', false);
    }

    // TC-ADM-HERO-007
    // Memperbarui konfigurasi Hero dan menampilkan perubahan pada halaman utama.
    public function test_tc_adm_hero_007_memperbarui_konfigurasi_hero(): void
    {
        $this->loginAdmin();

        $setting = $this->buatSettingHero();

        $response = $this->put(
            route('admin.landing-settings.update', $setting->id),
            [
                'hero_title' => 'Petualangan Baru Kalisawah',
                'hero_subtitle' => 'Rasakan wisata alam yang menyenangkan.',
            ]
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('landing_settings', [
            'id' => $setting->id,
            'hero_title' => 'Petualangan Baru Kalisawah',
            'hero_subtitle' => 'Rasakan wisata alam yang menyenangkan.',
        ]);

        $halamanUtama = $this->get('/');

        $halamanUtama->assertOk();
        $halamanUtama->assertSee('Petualangan Baru Kalisawah');
        $halamanUtama->assertSee('Rasakan wisata alam yang menyenangkan.');
    }

    // TC-ADM-HERO-008
    // Perubahan yang dibatalkan tidak mengubah konfigurasi sebelumnya.
    public function test_tc_adm_hero_008_data_tetap_ketika_perubahan_dibatalkan(): void
    {
        $this->loginAdmin();

        $setting = $this->buatSettingHero();

        // Admin membuka halaman pengaturan tanpa mengirim perubahan.
        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();

        $this->assertDatabaseHas('landing_settings', [
            'id' => $setting->id,
            'hero_title' => 'Judul Hero Lama',
            'hero_subtitle' => 'Subjudul Hero Lama',
        ]);
    }

    // TC-ADM-HERO-009
    // Data Hero tetap sama ketika admin tidak melakukan perubahan.
    public function test_tc_adm_hero_009_data_hero_tidak_berubah(): void
    {
        $this->loginAdmin();

        $setting = $this->buatSettingHero();

        $response = $this->get(route('admin.landing-settings.index'));

        $response->assertOk();

        $setting->refresh();

        $this->assertSame('Judul Hero Lama', $setting->hero_title);
        $this->assertSame('Subjudul Hero Lama', $setting->hero_subtitle);
    }

    // TC-ADM-HERO-010
    // Menampilkan kegagalan ketika penyimpanan konfigurasi tidak valid.
    public function test_tc_adm_hero_010_gagal_menyimpan_konfigurasi_tidak_valid(): void
    {
        $this->loginAdmin();

        $setting = $this->buatSettingHero();

        $response = $this->put(
            route('admin.landing-settings.update', $setting->id),
            [
                'hero_title' => str_repeat('A', 256),
                'hero_subtitle' => 'Subjudul Baru',
            ]
        );

        $response->assertSessionHasErrors('hero_title');

        $this->assertDatabaseHas('landing_settings', [
            'id' => $setting->id,
            'hero_title' => 'Judul Hero Lama',
            'hero_subtitle' => 'Subjudul Hero Lama',
        ]);
    }

    // TC-ADM-HERO-011
    // Menangani kegagalan unggah gambar slider.
    public function test_tc_adm_hero_011_gagal_mengunggah_gambar_tidak_valid(): void
    {
        $this->loginAdmin();

        Storage::fake('public');

        $setting = $this->buatSettingHero([
            'hero_image_path' => 'landing/hero-lama.jpg',
        ]);

        Storage::disk('public')->put(
            'landing/hero-lama.jpg',
            'gambar lama'
        );

        $response = $this->put(
            route('admin.landing-settings.update', $setting->id),
            [
                'hero_title' => 'Judul Hero Lama',
                'hero_subtitle' => 'Subjudul Hero Lama',
                'hero_image' => UploadedFile::fake()->create(
                    'gambar.txt',
                    10,
                    'text/plain'
                ),
            ]
        );

        $response->assertSessionHasErrors('hero_image');

        $this->assertDatabaseHas('landing_settings', [
            'id' => $setting->id,
            'hero_image_path' => 'landing/hero-lama.jpg',
        ]);

        Storage::disk('public')->assertExists('landing/hero-lama.jpg');
    }

    // TC-ADM-HERO-012
    // Berhasil memperbarui gambar slider dan menampilkannya pada halaman utama.
    public function test_tc_adm_hero_012_berhasil_memperbarui_gambar_slider(): void
    {
        $this->loginAdmin();

        Storage::fake('public');

        $setting = $this->buatSettingHero();

        $response = $this->put(
            route('admin.landing-settings.update', $setting->id),
            [
                'hero_title' => 'Judul Hero Baru',
                'hero_subtitle' => 'Subjudul Hero Baru',
                'hero_image' => UploadedFile::fake()->image('hero-baru.jpg'),
            ]
        );

        $response->assertRedirect();

        $setting->refresh();

        $this->assertNotNull($setting->hero_image_path);

        Storage::disk('public')->assertExists(
            $setting->hero_image_path
        );

        $halamanUtama = $this->get('/');

        $halamanUtama->assertOk();
        $halamanUtama->assertSee('Judul Hero Baru');
        $halamanUtama->assertSee(
            basename($setting->hero_image_path),
            false
        );
    }
}
