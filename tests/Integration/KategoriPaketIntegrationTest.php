<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\KategoriPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class KategoriPaketIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-05 Skenario 1:
     * Admin menambahkan kategori Outbound.
     * Kategori tersimpan dengan slug outbound
     * dan tampil di halaman utama.
     */
    public function test_admin_menambahkan_kategori_dan_tampil_di_halaman_utama(): void
    {
        Storage::fake('public');

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminpengujian@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        $response = $this->post(route('admin.kategori-paket.store'), [
            'nama_kategori' => 'Outbound',
            'tagline' => 'Petualangan seru',
            'deskripsi' => 'Paket kegiatan outbound',
            'gambar' => UploadedFile::fake()->image('outbound.jpg'),
        ]);

        $response->assertRedirect(route('admin.kategori-paket.index'));

        $this->assertDatabaseHas('kategori_paket', [
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound',
        ]);

        $halamanUtama = $this->get('/');

        $halamanUtama->assertStatus(200);
        $halamanUtama->assertSee('Outbound');
    }

    /**
     * IT-05 Skenario 2:
     * Admin menambahkan kategori dengan nama sama.
     * Mengikuti controller saat ini yang belum
     * memiliki validasi unique.
     */
    public function test_admin_dapat_menambahkan_nama_kategori_duplikat(): void
    {
        Storage::fake('public');

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminpengujian2@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        KategoriPaket::create([
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound',
            'deskripsi' => 'Kategori pertama',
            'gambar' => 'kategori_paket/outbound.jpg',
        ]);

        $response = $this->post(route('admin.kategori-paket.store'), [
            'nama_kategori' => 'Outbound',
            'tagline' => 'Outbound kedua',
            'deskripsi' => 'Kategori kedua',
            'gambar' => UploadedFile::fake()->image('outbound2.jpg'),
        ]);

        $response->assertRedirect(route('admin.kategori-paket.index'));

        $this->assertDatabaseCount('kategori_paket', 2);

        $this->assertDatabaseHas('kategori_paket', [
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound-' . now()->format('U'),
        ]);
    }
}
