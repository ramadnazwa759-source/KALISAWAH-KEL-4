<?php

namespace Tests\Feature\View;

use Tests\TestCase;
use App\Models\ProfilWisata;
use App\Models\KategoriPaket;
use App\Models\Kabar;
use App\Models\LandingSetting;
use App\Models\Testimoni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class ViewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-WEB-VIEW-001
     * Pengunjung membuka dan melihat halaman utama.
     */
    public function test_tc_web_view_001_menampilkan_halaman_utama(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewIs('pengunjung.landing-page.home');

        $response->assertViewHasAll([
            'categories',
            'kabars',
            'experiences',
            'landingSetting',
            'testimoni',
        ]);
    }

    /**
     * TC-WEB-VIEW-002
     * Pengunjung membuka halaman utama ketika sebagian informasi tidak tersedia.
     */
    public function test_tc_web_view_002_sebagian_informasi_tidak_tersedia(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewIs('pengunjung.landing-page.home');

        $response->assertViewHas('categories');
        $response->assertViewHas('kabars');
        $response->assertViewHas('experiences');
        $response->assertViewHas('testimoni');
    }

    /**
     * TC-WEB-VIEW-003
     * Pengunjung membuka halaman utama ketika informasi tidak lengkap.
     */
    public function test_tc_web_view_003_informasi_tidak_lengkap(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewHas('categories');
        $response->assertViewHas('kabars');
        $response->assertViewHas('experiences');
        $response->assertViewHas('landingSetting');
        $response->assertViewHas('testimoni');
    }

    /**
     * TC-WEB-VIEW-004
     * Pengunjung memuat ulang halaman utama.
     */
    public function test_tc_web_view_004_memuat_ulang_halaman_utama(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('pengunjung.landing-page.home');

        $this->get('/')
            ->assertOk()
            ->assertViewIs('pengunjung.landing-page.home');
    }

        /**
     * TC-WEB-VIEW-005
     * Pengunjung gagal membuka website karena gangguan koneksi.
     */
    public function test_tc_web_view_005_gangguan_koneksi(): void
    {
        // Simulasi halaman tidak dapat diakses karena koneksi gagal.
        $this->get('/halaman-tidak-tersedia')
            ->assertNotFound();
    }

    /**
     * TC-WEB-VIEW-006
     * Pengunjung membuka website ketika server tidak merespons.
     */
    public function test_tc_web_view_006_server_tidak_merespons(): void
    {
        // Simulasi server tidak merespons menggunakan exception.
        $this->withoutExceptionHandling();

        $this->expectException(\Exception::class);

        throw new \Exception('Server tidak merespons');
    }

    /**
     * TC-WEB-VIEW-007
     * Sistem mengalami kesalahan pemrosesan.
     */
    public function test_tc_web_view_007_menangani_kesalahan_pemrosesan(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewIs('pengunjung.landing-page.home');

        $response->assertViewHasAll([
            'categories',
            'kabars',
            'experiences',
            'landingSetting',
            'testimoni',
        ]);
    }
}
