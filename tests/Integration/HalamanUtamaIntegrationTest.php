<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\KategoriPaket;
use App\Models\Kabar;
use App\Models\LandingSetting;
use App\Models\Testimoni;
use App\Models\ProfilWisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class HalamanUtamaIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-01 Skenario 1:
     * Halaman utama dibuka ketika database berisi data.
     */
    public function test_halaman_utama_dengan_data_database(): void
    {
        // Data hero
        LandingSetting::create([
            'hero_title' => 'Selamat Datang di Kalisawah',
            'hero_subtitle' => 'Wisata alam dan petualangan',
        ]);

        // Data kategori paket
        KategoriPaket::create([
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound',
            'deskripsi' => 'Paket kegiatan outbound',
        ]);

        // Data logo mitra
        DB::table('client_logos')->insert([
            'company_name' => 'Mitra Pengujian',
            'logo_image_path' => 'client-logos/mitra.png',
        ]);

        // Data kabar
        Kabar::create([
            'judul' => 'Kegiatan Kalisawah',
            'isi_kabar' => 'Dokumentasi kegiatan wisata',
            'tanggal' => now()->toDateString(),
            'foto' => null,
            'slug' => 'kegiatan-kalisawah',
        ]);

        // Data ulasan
        Testimoni::create([
            'nama' => 'Pengunjung Pengujian',
            'instansi' => 'Poliwangi',
            'rating' => 5,
            'ulasan' => 'Wisata sangat menyenangkan',
            'foto_path' => null,
        ]);

        // Membuka halaman utama
        $response = $this->get('/');

        // Memastikan halaman berhasil dibuka
        $response->assertStatus(200);

        // Memastikan data database dikirim ke halaman
        $response->assertViewHas('categories');
        $response->assertViewHas('experiences');
        $response->assertViewHas('kabars');
        $response->assertViewHas('landingSetting');
        $response->assertViewHas('testimoni');
    }

    /**
     * IT-01 Skenario 2:
     * Halaman utama dibuka ketika database kosong.
     */
    public function test_halaman_utama_tetap_dapat_dibuka_ketika_database_kosong(): void
    {
        $response = $this->get('/');

        // Halaman tetap berhasil dibuka
        $response->assertStatus(200);

        // Data kosong tetap dapat ditampilkan
        $response->assertViewHas('categories', function ($data) {
            return $data->isEmpty();
        });

        $response->assertViewHas('kabars', function ($data) {
            return $data->isEmpty();
        });

        $response->assertViewHas('experiences', function ($data) {
            return $data->isEmpty();
        });

        $response->assertViewHas('testimoni', function ($data) {
            return $data->isEmpty();
        });
    }
}
