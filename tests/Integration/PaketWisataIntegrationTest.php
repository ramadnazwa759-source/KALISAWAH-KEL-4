<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\KategoriPaket;
use App\Models\PaketWisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PaketWisataIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-06 Skenario 1:
     * Admin menambahkan paket Aktif dan paket tampil
     * pada halaman kategori pengunjung.
     */
    public function test_admin_menambahkan_paket_aktif_dan_tampil_di_halaman_kategori(): void
    {
        Storage::fake('public');

        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound',
            'deskripsi' => 'Paket kegiatan outbound',
        ]);

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminpengujian@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        $response = $this->post(route('admin.paket-wisata.store'), [
            'kategori_paket_id' => $kategori->id,
            'nama_paket' => 'Outbound Adventure',
            'deskripsi' => 'Paket kegiatan outbound',
            'harga' => 150000,
            'kapasitas' => 20,
            'durasi' => '2 Jam',
            'status' => 'Aktif',
            'gambar' => UploadedFile::fake()->image('outbound.jpg'),
        ]);

        $response->assertRedirect(route('admin.paket-wisata.index'));

        $this->assertDatabaseHas('paket_wisata', [
            'nama_paket' => 'Outbound Adventure',
            'status' => 'Aktif',
            'kategori_paket_id' => $kategori->id,
        ]);

        $halamanKategori = $this->get(route('kategori.detail', [
            'slug' => 'outbound',
        ]));

        $halamanKategori->assertStatus(200);
        $halamanKategori->assertSee('Outbound Adventure');
    }

    /**
     * IT-06 Skenario 2:
     * Admin mengubah status paket menjadi Nonaktif.
     */
    public function test_admin_mengubah_status_paket_menjadi_nonaktif(): void
    {
        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Outbound',
            'slug' => 'outbound',
            'deskripsi' => 'Paket kegiatan outbound',
        ]);

        $paket = PaketWisata::create([
            'kategori_paket_id' => $kategori->id,
            'nama_paket' => 'Outbound Adventure',
            'deskripsi' => 'Paket kegiatan outbound',
            'harga' => 150000,
            'kapasitas' => 20,
            'durasi' => '2 Jam',
            'status' => 'Aktif',
        ]);

        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminpengujian@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        // Admin mengubah status paket menjadi Nonaktif
        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            [
                'kategori_paket_id' => $kategori->id,
                'nama_paket' => 'Outbound Adventure',
                'deskripsi' => 'Paket kegiatan outbound',
                'harga' => 150000,
                'kapasitas' => 20,
                'durasi' => '2 Jam',
                'status' => 'Nonaktif',
            ]
        );

        $response->assertRedirect(route('admin.paket-wisata.index'));

        // Memastikan perubahan status tersimpan
        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'status' => 'Nonaktif',
        ]);

        // Sesuai controller sekarang, paket tetap dikirim ke halaman pengunjung
        $halamanKategori = $this->get(route('kategori.detail', [
            'slug' => 'outbound',
        ]));

        $halamanKategori->assertStatus(200);
        $halamanKategori->assertSee('Outbound Adventure');
    }
}
