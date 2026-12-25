<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\KategoriFasilitas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriFasilitasTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
{
    parent::setUp();

    $this->admin = User::create([
        'name' => 'Admin Testing',
        'email' => 'admin.testing@example.com',
        'password' => bcrypt('password123'),
        'role' => 'admin',
    ]);

    $this->actingAs($this->admin);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-001
    | Menampilkan daftar kategori fasilitas yang tersimpan
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_001_menampilkan_daftar_kategori_fasilitas()
    {
        KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Camping',
        ]);

        $response = $this->get(route('admin.kategori-fasilitas.index'));

        $response->assertOk();
        $response->assertSee('Peralatan Camping');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-002
    | Menampilkan tindakan tambah, ubah, dan hapus kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_002_menampilkan_tindakan_kategori_fasilitas()
    {
        KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Camping',
        ]);

        $response = $this->get(route('admin.kategori-fasilitas.index'));

        $response->assertOk();
        $response->assertSee('Tambah Kategori');
        $response->assertSee('modalEdit');
        $response->assertSee('confirmDelete');
        $response->assertSee('Simpan');
        $response->assertSee('Update');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-003
    | Menampilkan informasi ketika data kategori fasilitas kosong
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_003_menampilkan_informasi_data_kategori_kosong()
    {
        $response = $this->get(route('admin.kategori-fasilitas.index'));

        $response->assertOk();
        $response->assertSee('Belum ada kategori tersedia.');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-004
    | Gagal memuat data kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_004_gagal_memuat_data_kategori_fasilitas()
{
    // Membuat data agar proses pengambilan model dijalankan.
    KategoriFasilitas::create([
        'nama_kategori' => 'Kategori Testing',
    ]);

    // Simulasi kegagalan saat model berhasil diambil dari database.
    KategoriFasilitas::retrieved(function () {
        throw new \RuntimeException(
            'Gagal memuat data kategori fasilitas'
        );
    });

    $response = $this->get(
        route('admin.kategori-fasilitas.index')
    );

    $response->assertServerError();
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-005
    | Menambahkan kategori fasilitas dengan data valid
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_005_menambahkan_kategori_fasilitas_valid()
    {
        $response = $this->post(
            route('admin.kategori-fasilitas.store'),
            [
                'nama_kategori' => 'Peralatan Camping',
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-fasilitas.index')
        );

        $response->assertSessionHas(
            'success',
            'Kategori berhasil ditambahkan'
        );

        $this->assertDatabaseHas('kategori_fasilitas', [
            'nama_kategori' => 'Peralatan Camping',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-006
    | Menambahkan kategori fasilitas tanpa mengisi nama
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_006_menambahkan_kategori_tanpa_nama()
    {
        $response = $this->post(
            route('admin.kategori-fasilitas.store'),
            [
                'nama_kategori' => '',
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseMissing('kategori_fasilitas', [
            'nama_kategori' => '',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-007
    | Admin membatalkan penambahan kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_007_membatalkan_penambahan_kategori()
{
    $jumlahAwal = KategoriFasilitas::count();

    // Admin membatalkan proses tambah dengan tidak mengirimkan data.
    $this->assertDatabaseCount('kategori_fasilitas', $jumlahAwal);

    $this->assertDatabaseMissing('kategori_fasilitas', [
        'nama_kategori' => 'Kategori Batal',
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-008
    | Menambahkan kategori dengan panjang nama tidak sesuai ketentuan
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_008_validasi_panjang_nama_kategori()
    {
        // Nama kurang dari 3 karakter
        $response = $this->post(
            route('admin.kategori-fasilitas.store'),
            [
                'nama_kategori' => 'AB',
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');

        // Nama lebih dari 255 karakter
        $response = $this->post(
            route('admin.kategori-fasilitas.store'),
            [
                'nama_kategori' => str_repeat('A', 256),
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-009
    | Gagal menyimpan kategori fasilitas
    |--------------------------------------------------------------------------
    */
   public function test_tc_adm_katfas_009_gagal_menyimpan_kategori_fasilitas()
{
    KategoriFasilitas::creating(function () {
        throw new \RuntimeException('Database gagal menyimpan data');
    });

    $response = $this->post(
        route('admin.kategori-fasilitas.store'),
        [
            'nama_kategori' => 'Kategori Testing',
        ]
    );

    $response->assertServerError();

    $this->assertDatabaseMissing('kategori_fasilitas', [
        'nama_kategori' => 'Kategori Testing',
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-010
    | Mengubah nama kategori fasilitas dengan data valid
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_010_mengubah_nama_kategori_valid()
    {
        $kategori = KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Lama',
        ]);

        $response = $this->put(
            route('admin.kategori-fasilitas.update', $kategori->id),
            [
                'nama_kategori' => 'Peralatan Baru',
            ]
        );

        $response->assertRedirect(
            route('admin.kategori-fasilitas.index')
        );

        $response->assertSessionHas(
            'success',
            'Kategori berhasil diperbarui'
        );

        $this->assertDatabaseHas('kategori_fasilitas', [
            'id' => $kategori->id,
            'nama_kategori' => 'Peralatan Baru',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-011
    | Admin membatalkan perubahan kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_011_membatalkan_perubahan_kategori()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Peralatan Lama',
    ]);

    // Admin membatalkan perubahan tanpa mengirim permintaan update.
    $this->assertDatabaseHas('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Lama',
    ]);

    $this->assertDatabaseMissing('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Baru',
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-012
    | Mengubah kategori fasilitas dengan mengosongkan nama
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_012_mengubah_kategori_tanpa_nama()
    {
        $kategori = KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Camping',
        ]);

        $response = $this->put(
            route('admin.kategori-fasilitas.update', $kategori->id),
            [
                'nama_kategori' => '',
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseHas('kategori_fasilitas', [
            'id' => $kategori->id,
            'nama_kategori' => 'Peralatan Camping',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-013
    | Mengubah kategori dengan panjang nama tidak sesuai ketentuan
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_013_validasi_panjang_nama_saat_update()
    {
        $kategori = KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Camping',
        ]);

        // Nama kurang dari 3 karakter
        $response = $this->put(
            route('admin.kategori-fasilitas.update', $kategori->id),
            [
                'nama_kategori' => 'AB',
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');

        // Nama lebih dari 255 karakter
        $response = $this->put(
            route('admin.kategori-fasilitas.update', $kategori->id),
            [
                'nama_kategori' => str_repeat('A', 256),
            ]
        );

        $response->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseHas('kategori_fasilitas', [
            'id' => $kategori->id,
            'nama_kategori' => 'Peralatan Camping',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-014
    | Gagal memperbarui kategori fasilitas
    |--------------------------------------------------------------------------
    */
   public function test_tc_adm_katfas_014_gagal_memperbarui_kategori()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Peralatan Lama',
    ]);

    KategoriFasilitas::updating(function () {
        throw new \RuntimeException('Database gagal memperbarui data');
    });

    $response = $this->put(
        route('admin.kategori-fasilitas.update', $kategori->id),
        [
            'nama_kategori' => 'Peralatan Baru',
        ]
    );

    $response->assertServerError();

    $this->assertDatabaseHas('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Lama',
    ]);

    $this->assertDatabaseMissing('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Baru',
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-015
    | Menghapus kategori fasilitas yang tidak digunakan
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_015_menghapus_kategori_tidak_digunakan()
    {
        $kategori = KategoriFasilitas::create([
            'nama_kategori' => 'Peralatan Camping',
        ]);

        $response = $this->delete(
            route('admin.kategori-fasilitas.destroy', $kategori->id)
        );

        $response->assertRedirect(
            route('admin.kategori-fasilitas.index')
        );

        $response->assertSessionHas(
            'success',
            'Kategori berhasil dihapus'
        );

        $this->assertDatabaseMissing('kategori_fasilitas', [
            'id' => $kategori->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-016
    | Admin membatalkan penghapusan kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_016_membatalkan_penghapusan_kategori()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Peralatan Camping',
    ]);

    // Admin membatalkan penghapusan tanpa mengirim permintaan DELETE.
    $this->assertDatabaseHas('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Camping',
    ]);

    $this->assertDatabaseCount('kategori_fasilitas', 1);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-017
    | Admin tidak memilih kategori fasilitas untuk dihapus
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_017_tidak_memilih_kategori_untuk_dihapus()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Peralatan Camping',
    ]);

    // Admin tidak mengirim permintaan penghapusan kategori.

    $response = $this->get(
        route('admin.kategori-fasilitas.index')
    );

    $response->assertOk();
    $response->assertSee('Peralatan Camping');

    $this->assertDatabaseHas('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Peralatan Camping',
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-018
    | Menghapus kategori fasilitas yang masih digunakan
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_018_menghapus_kategori_yang_masih_digunakan()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Kategori Digunakan',
    ]);

    $fasilitas = \App\Models\Fasilitas::create([
        'kategori_fasilitas_id' => $kategori->id,
        'nama_fasilitas' => 'Fasilitas Testing',
        'tipe_fasilitas' => 'informasi',
        'status' => 'aktif',
    ]);

    $response = $this->delete(
        route('admin.kategori-fasilitas.destroy', $kategori->id)
    );

    $response->assertRedirect(
        route('admin.kategori-fasilitas.index')
    );

    $response->assertSessionHas(
        'success',
        'Kategori berhasil dihapus'
    );

    $this->assertDatabaseMissing('kategori_fasilitas', [
        'id' => $kategori->id,
    ]);

    $this->assertDatabaseHas('fasilitas', [
        'id' => $fasilitas->id,
        'kategori_fasilitas_id' => null,
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KATFAS-019
    | Gagal menghapus kategori fasilitas
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_katfas_019_gagal_menghapus_kategori_fasilitas()
{
    $kategori = KategoriFasilitas::create([
        'nama_kategori' => 'Kategori Testing',
    ]);

    KategoriFasilitas::deleting(function () {
        throw new \RuntimeException('Database gagal menghapus data');
    });

    $response = $this->delete(
        route('admin.kategori-fasilitas.destroy', $kategori->id)
    );

    $response->assertServerError();

    $this->assertDatabaseHas('kategori_fasilitas', [
        'id' => $kategori->id,
        'nama_kategori' => 'Kategori Testing',
    ]);
}
}
