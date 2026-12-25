<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PanduanBookingTest extends TestCase
{
    use RefreshDatabase;
    // Sesuaikan URL ini jika route pada project berbeda.
    private string $homeUrl = '/';
    private string $panduanUrl = '/panduan-booking';

    // TC-WEB-PANDUAN-001
    // Tombol tampil dan mengarah ke halaman panduan.
    public function test_tc_web_panduan_001_tombol_tampil_dan_mengarah_ke_panduan(): void
    {
        $response = $this->get($this->homeUrl);

        $response->assertOk();
        $response->assertSee('Panduan Booking');
        $response->assertSee($this->panduanUrl);
    }

    // TC-WEB-PANDUAN-002
    // Tampilan desktop dan mobile.
    public function test_tc_web_panduan_002_tampilan_desktop_dan_mobile(): void
    {
        $this->markTestSkipped(
            'Pengujian tampilan desktop dan mobile memerlukan Browser/E2E Testing.'
        );
    }

    // TC-WEB-PANDUAN-003
    // Tombol tetap tampil setelah halaman utama dimuat ulang.
    public function test_tc_web_panduan_003_tombol_setelah_halaman_utama_dimuat_ulang(): void
    {
        $responsePertama = $this->get($this->homeUrl);
        $responseKedua = $this->get($this->homeUrl);

        $responsePertama->assertOk();
        $responsePertama->assertSee('Panduan Booking');

        $responseKedua->assertOk();
        $responseKedua->assertSee('Panduan Booking');
    }

    // TC-WEB-PANDUAN-004
    // Keberadaan tombol pada Hero Section.
    public function test_tc_web_panduan_004_keberadaan_tombol_pada_hero(): void
    {
        $response = $this->get($this->homeUrl);

        $response->assertOk();
        $response->assertSee('Panduan Booking');
        $response->assertSee($this->panduanUrl);
    }

    // TC-WEB-PANDUAN-005
    // Navigasi tombol Panduan Booking.
    
public function test_tc_web_panduan_005_navigasi_tombol(): void
{
    $response = $this->get($this->homeUrl);

    $response->assertOk();

    $response->assertSee(
        'href="http://localhost/panduan-booking"',
        false
    );
}

    // TC-WEB-PANDUAN-006
    // Halaman panduan dapat dibuka melalui tombol.
    public function test_tc_web_panduan_006_halaman_panduan_melalui_tombol(): void
    {
        $response = $this->get($this->panduanUrl);

        $response->assertOk();
        $response->assertSee('Panduan Booking');
    }

    // TC-WEB-PANDUAN-007
    // Akses URL Panduan Booking secara langsung.
    public function test_tc_web_panduan_007_akses_url_langsung(): void
    {
        $response = $this->get($this->panduanUrl);

        $response->assertOk();
        $response->assertSee('Panduan Booking');
    }

    // TC-WEB-PANDUAN-008
    // Kembali ke halaman utama.
    public function test_tc_web_panduan_008_kembali_ke_halaman_utama(): void
    {
        $responsePanduan = $this->get($this->panduanUrl);
        $responsePanduan->assertOk();

        // Memastikan halaman utama dapat diakses kembali.
        $responseBeranda = $this->get($this->homeUrl);

        $responseBeranda->assertOk();
    }

    // TC-WEB-PANDUAN-009
    // Memuat ulang halaman Panduan Booking.
    public function test_tc_web_panduan_009_memuat_ulang_halaman_panduan(): void
    {
        $responsePertama = $this->get($this->panduanUrl);
        $responseKedua = $this->get($this->panduanUrl);

        $responsePertama->assertOk();
        $responseKedua->assertOk();

        $responseKedua->assertSee('Panduan Booking');
    }

    // TC-WEB-PANDUAN-010
    // Penanganan kegagalan akses halaman panduan.
    public function test_tc_web_panduan_010_penanganan_kegagalan_akses(): void
    {
        $this->markTestSkipped(
            'Pengujian ini memerlukan mekanisme penanganan kegagalan akses yang diterapkan pada aplikasi.'
        );
    }

    // TC-WEB-PANDUAN-011
    // Konten Panduan Booking tampil.
    public function test_tc_web_panduan_011_konten_panduan_tampil(): void
    {
        $response = $this->get($this->panduanUrl);

        $response->assertOk();
        $response->assertSee('Panduan Booking');
    }

    // TC-WEB-PANDUAN-012
    // URL Panduan Booking tidak valid.
    public function test_tc_web_panduan_012_url_tidak_valid(): void
    {
        $response = $this->get('/panduan-booking-tidak-valid');

        $response->assertNotFound();
    }
public function test_debug_database_testing(): void
{
    $this->assertTrue(
        \Illuminate\Support\Facades\Schema::hasTable('kategori_paket'),
        'Tabel kategori_paket tidak tersedia pada database testing.'
    );
}

    }
