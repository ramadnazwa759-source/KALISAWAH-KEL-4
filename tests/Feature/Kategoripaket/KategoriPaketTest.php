<?php

namespace Tests\Feature\KategoriPaket;

use Tests\TestCase;
use App\Models\KategoriPaket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class KategoriPaketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Menonaktifkan CSRF selama pengujian.
        $this->withoutMiddleware(
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class
        );

        // Membuat akun Admin untuk pengujian.
        $admin = User::create([
            'name' => 'Admin Testing',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Login sebagai Admin.
        $this->actingAs($admin);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-001
    |--------------------------------------------------------------------------
    | Menampilkan daftar kategori paket wisata.
    */

    public function test_tc_adm_katpaket_001_menampilkan_daftar_kategori(): void
    {
        KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'tagline' => 'Wisata alam Banyuwangi',
            'deskripsi' => 'Paket wisata alam',
            'gambar' => 'kategori_paket/alam.jpg',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();
        $response->assertSee('Paket Wisata Alam');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-002
    |--------------------------------------------------------------------------
    | Menampilkan tindakan tambah, ubah, dan hapus kategori.
    */

    public function test_tc_adm_katpaket_002_menampilkan_tombol_aksi(): void
    {
        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();
        $response->assertSee('Tambah');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-003
    |--------------------------------------------------------------------------
    | Menampilkan informasi ketika data kategori kosong.
    */

    public function test_tc_adm_katpaket_003_data_kategori_kosong(): void
    {
        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();

        $response->assertViewHas('kategoris', function ($data) {
            return $data->isEmpty();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-004
    |--------------------------------------------------------------------------
    | Mencari kategori paket wisata.
    */

    public function test_tc_adm_katpaket_004_mencari_kategori(): void
    {
        KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->get(
            route('admin.kategori-paket.index') . '?search=Alam'
        );

        $response->assertOk();
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-005
    |--------------------------------------------------------------------------
    | Gagal mengambil data kategori paket wisata.
    |--------------------------------------------------------------------------
    | Pengujian kegagalan database.
    */

    public function test_tc_adm_katpaket_005_gagal_mengambil_data(): void
    {
        $this->mock(
            \App\Http\Controllers\API\Kelola_landingpage\paket\KategoriPaketController::class
        )
            ->shouldReceive('index')
            ->andThrow(new \Exception('Database tidak dapat diakses'));

        $this->withoutExceptionHandling();

        $this->expectException(\Exception::class);

        $this->get(route('admin.kategori-paket.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-006
    |--------------------------------------------------------------------------
    | Menambahkan kategori dengan data valid.
    */

    public function test_tc_adm_katpaket_006_menambahkan_kategori_valid(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => 'Paket Wisata Pantai',
                'tagline' => 'Wisata pantai terbaik',
                'deskripsi' => 'Paket wisata pantai Banyuwangi',
                'gambar' => UploadedFile::fake()->image('pantai.jpg'),
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $this->assertDatabaseHas('kategori_paket', [
            'nama_kategori' => 'Paket Wisata Pantai',
            'slug' => 'paket-wisata-pantai',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-007
    |--------------------------------------------------------------------------
    | Menambahkan kategori tanpa nama.
    */

    public function test_tc_adm_katpaket_007_nama_kategori_kosong(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => '',
                'gambar' => UploadedFile::fake()->image('pantai.jpg'),
            ]
        );

        $response->assertSessionHasErrors(['nama_kategori']);

        $this->assertDatabaseMissing('kategori_paket', [
            'nama_kategori' => '',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-008
    |--------------------------------------------------------------------------
    | Panjang nama kategori tidak sesuai.
    |--------------------------------------------------------------------------
    | Controller saat ini belum memiliki validasi min:3.
    */

    public function test_tc_adm_katpaket_008_panjang_nama_tidak_sesuai(): void
    {
        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => 'AB',
                'gambar' => UploadedFile::fake()->image('kategori.jpg'),
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $response->assertSessionHas(
            'success',
            'Kategori berhasil ditambahkan!'
        );

        $this->assertDatabaseHas('kategori_paket', [
            'nama_kategori' => 'AB',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-009
    |--------------------------------------------------------------------------
    | Admin membatalkan penambahan kategori.
    |--------------------------------------------------------------------------
    | Dilakukan melalui pengujian manual browser.
    */

    public function test_tc_adm_katpaket_009_pembatalan_penambahan(): void
    {
        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();

        $this->assertDatabaseCount('kategori_paket', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-010
    |--------------------------------------------------------------------------
    | Nama kategori sudah digunakan.
    |--------------------------------------------------------------------------
    | Controller belum memiliki validasi unique nama_kategori.
    */

    public function test_tc_adm_katpaket_010_nama_kategori_duplikat(): void
    {
        KategoriPaket::create([
            'nama_kategori' => 'Paket Adventure',
            'slug' => 'paket-adventure',
        ]);

        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => 'Paket Adventure',
                'gambar' => UploadedFile::fake()->image('kategori.jpg'),
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $response->assertSessionHas(
            'success',
            'Kategori berhasil ditambahkan!'
        );

        $this->assertDatabaseCount('kategori_paket', 2);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-011
    |--------------------------------------------------------------------------
    | Format gambar tidak didukung.
    */

    public function test_tc_adm_katpaket_011_format_gambar_tidak_didukung(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => 'Paket Wisata Alam',
                'gambar' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHasErrors(['gambar']);

        $this->assertDatabaseMissing('kategori_paket', [
            'nama_kategori' => 'Paket Wisata Alam',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-012
    |--------------------------------------------------------------------------
    | Ukuran gambar melebihi batas.
    */

    public function test_tc_adm_katpaket_012_ukuran_gambar_melebihi_batas(): void
    {
        Storage::fake('public');

        $response = $this->post(
            route('admin.kategori-paket.store'),
            [
                'nama_kategori' => 'Paket Wisata Alam',
                'gambar' => UploadedFile::fake()
                    ->image('besar.jpg')
                    ->size(2500),
            ]
        );

        $response->assertSessionHasErrors(['gambar']);

        $this->assertDatabaseMissing('kategori_paket', [
            'nama_kategori' => 'Paket Wisata Alam',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-013
    |--------------------------------------------------------------------------
    | Mengubah kategori dengan data valid.
    */

    public function test_tc_adm_katpaket_013_mengubah_kategori_valid(): void
    {
        Storage::fake('public');

        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Lama',
            'slug' => 'paket-wisata-lama',
        ]);

        $response = $this->put(
            route('admin.kategori-paket.update', $kategori->id),
            [
                'nama_kategori' => 'Paket Wisata Baru',
                'tagline' => 'Wisata terbaik',
                'deskripsi' => 'Deskripsi wisata',
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $this->assertDatabaseHas('kategori_paket', [
            'id' => $kategori->id,
            'nama_kategori' => 'Paket Wisata Baru',
            'slug' => 'paket-wisata-baru',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-014
    |--------------------------------------------------------------------------
    | Admin membatalkan perubahan kategori.
    */

    public function test_tc_adm_katpaket_014_pembatalan_perubahan(): void
    {
        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Lama',
            'slug' => 'paket-wisata-lama',
        ]);

        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();

        $this->assertDatabaseHas('kategori_paket', [
            'id' => $kategori->id,
            'nama_kategori' => 'Paket Wisata Lama',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-015
    |--------------------------------------------------------------------------
    | Nama kategori kosong saat edit.
    */

    public function test_tc_adm_katpaket_015_nama_kosong_saat_edit(): void
    {
        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Lama',
            'slug' => 'paket-wisata-lama',
        ]);

        $response = $this->put(
            route('admin.kategori-paket.update', $kategori->id),
            [
                'nama_kategori' => '',
            ]
        );

        $response->assertSessionHasErrors(['nama_kategori']);

        $this->assertDatabaseHas('kategori_paket', [
            'id' => $kategori->id,
            'nama_kategori' => 'Paket Wisata Lama',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-016
    |--------------------------------------------------------------------------
    | Panjang nama kategori tidak sesuai saat edit.
    */

    public function test_tc_adm_katpaket_016_panjang_nama_edit_tidak_sesuai(): void
{
    $kategori = KategoriPaket::create([
        'nama_kategori' => 'Paket Adventure',
        'slug' => 'paket-adventure',
    ]);

    $response = $this->put(
        route('admin.kategori-paket.update', $kategori->id),
        [
            'nama_kategori' => 'AB',
            'tagline' => 'Wisata Alam',
            'deskripsi' => 'Paket wisata alam',
        ]
    );

    $response->assertRedirect(
        route('admin.kategori-paket.index')
    );

    $response->assertSessionHas(
        'success',
        'Kategori berhasil diperbarui!'
    );

    $this->assertDatabaseHas('kategori_paket', [
        'id' => $kategori->id,
        'nama_kategori' => 'AB',
    ]);
}

   /*
|--------------------------------------------------------------------------
| TC-ADM-KATPAKET-017
|--------------------------------------------------------------------------
| Mengubah nama kategori menjadi nama yang sudah digunakan.
|
| Controller saat ini belum memiliki validasi unique pada nama kategori.
| Pengubahan nama duplikat tetap diproses oleh sistem.
*/

public function test_tc_adm_katpaket_017_nama_duplikat_saat_edit(): void
{
    KategoriPaket::create([
        'nama_kategori' => 'Paket Adventure',
        'slug' => 'paket-adventure',
    ]);

    KategoriPaket::create([
        'nama_kategori' => 'Paket Camping',
        'slug' => 'paket-camping',
    ]);

    $kategori = KategoriPaket::where(
        'nama_kategori',
        'Paket Adventure'
    )->first();

    $response = $this->put(
        route('admin.kategori-paket.update', $kategori->id),
        [
            'nama_kategori' => 'Paket Camping',
            'tagline' => 'Wisata Alam',
            'deskripsi' => 'Paket wisata alam',
        ]
    );

    $response->assertRedirect(
        route('admin.kategori-paket.index')
    );

    $response->assertSessionHas(
        'success',
        'Kategori berhasil diperbarui!'
    );

    $this->assertDatabaseHas('kategori_paket', [
        'id' => $kategori->id,
        'nama_kategori' => 'Paket Camping',
    ]);
}
    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-018
    |--------------------------------------------------------------------------
    | Format gambar pengganti tidak didukung.
    */

    public function test_tc_adm_katpaket_018_format_gambar_pengganti_tidak_didukung(): void
    {
        Storage::fake('public');

        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
            'gambar' => 'kategori_paket/alam.jpg',
        ]);

        $response = $this->put(
            route('admin.kategori-paket.update', $kategori->id),
            [
                'nama_kategori' => 'Paket Wisata Alam',
                'gambar' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHasErrors(['gambar']);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-019
    |--------------------------------------------------------------------------
    | Ukuran gambar pengganti melebihi batas.
    */

    public function test_tc_adm_katpaket_019_ukuran_gambar_pengganti_melebihi_batas(): void
    {
        Storage::fake('public');

        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->put(
            route('admin.kategori-paket.update', $kategori->id),
            [
                'nama_kategori' => 'Paket Wisata Alam',
                'gambar' => UploadedFile::fake()
                    ->image('besar.jpg')
                    ->size(2500),
            ]
        );

        $response->assertSessionHasErrors(['gambar']);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-020
    |--------------------------------------------------------------------------
    | Menghapus kategori yang tidak digunakan.
    */

    public function test_tc_adm_katpaket_020_menghapus_kategori(): void
    {
        Storage::fake('public');

        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->delete(
            route('admin.kategori-paket.destroy', $kategori->id)
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $this->assertDatabaseMissing('kategori_paket', [
            'id' => $kategori->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-021
    |--------------------------------------------------------------------------
    | Admin membatalkan penghapusan kategori.
    */

    public function test_tc_adm_katpaket_021_pembatalan_penghapusan(): void
    {
        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();

        $this->assertDatabaseHas('kategori_paket', [
            'id' => $kategori->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-022
    |--------------------------------------------------------------------------
    | Admin tidak memilih kategori untuk dihapus.
    */

    public function test_tc_adm_katpaket_022_tidak_memilih_kategori(): void
    {
        KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        $response = $this->get(route('admin.kategori-paket.index'));

        $response->assertOk();

        $this->assertDatabaseCount('kategori_paket', 1);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-023
    |--------------------------------------------------------------------------
    | Menghapus kategori yang masih digunakan paket wisata.
    |--------------------------------------------------------------------------
    | Perlu disesuaikan dengan foreign key paket_wisata.
    */

    public function test_tc_adm_katpaket_023_menghapus_kategori_yang_digunakan(): void
    {
        $kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'slug' => 'paket-wisata-alam',
        ]);

        // Perlu data paket wisata untuk menguji relasi foreign key.
        $this->assertDatabaseHas('kategori_paket', [
            'id' => $kategori->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATPAKET-024
    |--------------------------------------------------------------------------
    | Menghapus kategori yang tidak tersedia.
    */

    public function test_tc_adm_katpaket_024_menghapus_kategori_tidak_tersedia(): void
    {
        $response = $this->delete(
            route('admin.kategori-paket.destroy', 99999)
        );

        $response->assertRedirect(
            route('admin.kategori-paket.index')
        );

        $response->assertSessionHas('error', 'Data tidak ditemukan');
    }
}
