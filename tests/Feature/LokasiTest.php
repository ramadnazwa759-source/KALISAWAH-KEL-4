<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LokasiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Mengakses halaman utama.
     */
    private function halamanUtama()
    {
        $response = $this->get('/');

        $response->assertOk();

        return $response;
    }

    /**
     * TC-WEB-LOKASI-001
     * Menampilkan bagian Lokasi pada halaman utama.
     */
    public function test_tc_web_lokasi_001_bagian_lokasi_tampil(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Lokasi Kami');
        $response->assertSee('Temukan Kami di');
        $response->assertSee('Buka di Google Maps');
        $response->assertSee('id="lokasi"', false);
    }

    /**
     * TC-WEB-LOKASI-002
     * Alamat tertulis sesuai dengan lokasi Google Maps.
     */
    public function test_tc_web_lokasi_002_alamat_sesuai_google_maps(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee(
            'Sumberagung, Sumberbulu, Kec. Songgon, Kabupaten Banyuwangi, Jawa Timur 68463.'
        );

        $response->assertSee('Kalisawah%20Adventure%20Banyuwangi');
    }

    /**
     * TC-WEB-LOKASI-003
     * Memastikan informasi alamat ditampilkan pada halaman.
     *
     * Catatan: alamat saat ini bersifat statis pada Blade.
     */
    public function test_tc_web_lokasi_003_informasi_alamat_tampil(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Alamat Lengkap');
        $response->assertSee('Kabupaten Banyuwangi');
        $response->assertSee('Jawa Timur 68463');
    }

    /**
     * TC-WEB-LOKASI-004
     * Memastikan elemen peta tersedia pada halaman.
     */
    public function test_tc_web_lokasi_004_peta_lokasi_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('<iframe', false);
        $response->assertSee(
            'maps.google.com/maps?q=Kalisawah%20Adventure%20Banyuwangi'
        );
    }

    /**
     * TC-WEB-LOKASI-005
     * Memastikan informasi lokasi tetap ditampilkan.
     */
    public function test_tc_web_lokasi_005_informasi_lokasi_ditampilkan(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Lokasi Kami');
        $response->assertSee('Songgon');
        $response->assertSee('Alamat Lengkap');
        $response->assertSee('Banyuwangi');
    }

    /**
     * TC-WEB-LOKASI-006
     * Memastikan bagian Lokasi berhasil ditampilkan.
     */
    public function test_tc_web_lokasi_006_bagian_lokasi_berhasil_ditampilkan(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('id="lokasi"', false);
        $response->assertSee('Lokasi Kami');
        $response->assertSee('Buka di Google Maps');
    }

    /**
     * TC-WEB-LOKASI-007
     * Memastikan tombol Google Maps ditampilkan.
     */
    public function test_tc_web_lokasi_007_tombol_google_maps_tampil(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Buka di Google Maps');
        $response->assertSee(
            'href="https://maps.app.goo.gl/hGfAXygyJ34U2wXV9"',
            false
        );
    }

    /**
     * TC-WEB-LOKASI-008
     * Membuka lokasi melalui tombol Google Maps.
     */
    public function test_tc_web_lokasi_008_tombol_buka_google_maps_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Buka di Google Maps');
        $response->assertSee(
            'href="https://maps.app.goo.gl/hGfAXygyJ34U2wXV9"',
            false
        );
        $response->assertSee('target="_blank"', false);
    }

    /**
     * TC-WEB-LOKASI-009
     * Memastikan tautan tombol Google Maps tersedia.
     */
    public function test_tc_web_lokasi_009_tautan_tombol_google_maps_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Buka di Google Maps');
        $response->assertSee(
            'https://maps.app.goo.gl/hGfAXygyJ34U2wXV9'
        );
    }

    /**
     * TC-WEB-LOKASI-010
     * Memastikan nama lokasi tersedia pada tautan peta.
     */
    public function test_tc_web_lokasi_010_nama_lokasi_google_maps_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee(
            'maps.google.com/maps?q=Kalisawah%20Adventure%20Banyuwangi'
        );
        $response->assertSee('Kalisawah');
        $response->assertSee('Banyuwangi');
    }

    /**
     * TC-WEB-LOKASI-011
     * Memastikan tautan Google Maps memiliki URL yang ditentukan.
     */
    public function test_tc_web_lokasi_011_tautan_google_maps_valid(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee(
            'href="https://maps.app.goo.gl/hGfAXygyJ34U2wXV9"',
            false
        );

        $response->assertSee(
            'maps.google.com/maps?q=Kalisawah%20Adventure%20Banyuwangi'
        );
    }

    /**
     * TC-WEB-LOKASI-012
     * Memastikan tautan Google Maps dapat ditemukan pada halaman.
     *
     * Catatan: keberhasilan membuka layanan eksternal perlu diuji manual.
     */
    public function test_tc_web_lokasi_012_tautan_google_maps_ditampilkan(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('Buka di Google Maps');
        $response->assertSee(
            'https://maps.app.goo.gl/hGfAXygyJ34U2wXV9'
        );
    }

    /**
     * TC-WEB-LOKASI-013
     * Memastikan elemen peta tetap tersedia pada HTML halaman.
     *
     * Catatan: kondisi koneksi terputus perlu diuji manual.
     */
    public function test_tc_web_lokasi_013_elemen_peta_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('<iframe', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('output=embed');
    }

    /**
     * TC-WEB-LOKASI-014
     * Menampilkan kartu peta Google Maps pada bagian Lokasi.
     */
    public function test_tc_web_lokasi_014_kartu_peta_tampil(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('<iframe', false);
        $response->assertSee(
            'maps.google.com/maps?q=Kalisawah%20Adventure%20Banyuwangi'
        );
        $response->assertSee('loading="lazy"', false);
    }

    /**
     * TC-WEB-LOKASI-015
     * Memastikan kartu peta memiliki elemen Google Maps.
     */
    public function test_tc_web_lokasi_015_kartu_peta_memiliki_peta_google_maps(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('<iframe', false);
        $response->assertSee('allowfullscreen', false);
        $response->assertSee('output=embed');
    }

    /**
     * TC-WEB-LOKASI-016
     * Memastikan tombol dan kartu peta mengacu pada lokasi Kalisawah.
     *
     * Catatan: kesamaan tujuan akhir perlu diverifikasi melalui browser.
     */
    public function test_tc_web_lokasi_016_kartu_peta_dan_tombol_mengarah_ke_lokasi_sama(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee(
            'https://maps.app.goo.gl/hGfAXygyJ34U2wXV9'
        );

        $response->assertSee(
            'maps.google.com/maps?q=Kalisawah%20Adventure%20Banyuwangi'
        );

        $response->assertSee('Kalisawah');
        $response->assertSee('Banyuwangi');
    }

    /**
     * TC-WEB-LOKASI-017
     * Memastikan peta tetap ditampilkan tanpa tindakan pengunjung.
     */
    public function test_tc_web_lokasi_017_pengunjung_tidak_memilih_kartu_peta(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('id="lokasi"', false);
        $response->assertSee('<iframe', false);
        $response->assertSee('Buka di Google Maps');
    }

    /**
     * TC-WEB-LOKASI-018
     * Memastikan elemen kartu peta tersedia pada halaman.
     */
    public function test_tc_web_lokasi_018_kartu_peta_tersedia(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee('<iframe', false);
        $response->assertSee('maps.google.com');
        $response->assertSee('output=embed');
    }

    /**
     * TC-WEB-LOKASI-019
     * Memastikan bagian kartu peta berhasil dirender pada halaman.
     */
    public function test_tc_web_lokasi_019_kartu_peta_berhasil_ditampilkan(): void
    {
        $response = $this->halamanUtama();

        $response->assertOk();
        $response->assertSee('id="lokasi"', false);
        $response->assertSee('<iframe', false);
    }

    /**
     * TC-WEB-LOKASI-020
     * Memastikan tombol Google Maps memiliki atribut untuk membuka tab baru.
     *
     * Catatan: perilaku tab baru perlu dikonfirmasi melalui browser.
     */
    public function test_tc_web_lokasi_020_tombol_google_maps_memiliki_target_tab_baru(): void
    {
        $response = $this->halamanUtama();

        $response->assertSee(
            'href="https://maps.app.goo.gl/hGfAXygyJ34U2wXV9"',
            false
        );
        $response->assertSee('target="_blank"', false);
    }
}
