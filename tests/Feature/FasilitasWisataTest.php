<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Fasilitas;
use App\Models\KategoriFasilitas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FasilitasWisataTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $id = DB::table('users')->insertGetId([
            'name' => 'Admin Testing',
            'email' => 'admin.fasilitas@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ], 'id_user');

        $this->admin = User::findOrFail($id);

        $this->actingAs($this->admin);

        $this->kategori = KategoriFasilitas::create([
            'nama_kategori' => 'Fasilitas Umum',
        ]);

        Storage::fake('public');
    }

    private function buatFasilitas(array $data = [])
    {
        return Fasilitas::create(array_merge([
            'kategori_fasilitas_id' => $this->kategori->id,
            'nama_fasilitas' => 'Kolam Renang',
            'tipe_fasilitas' => 'sewa',
            'harga' => 50000,
            'stok' => 10,
            'deskripsi' => 'Fasilitas untuk pengunjung',
            'gambar' => null,
            'status' => 'aktif',
        ], $data));
    }

    private function dataFasilitas(array $data = [])
    {
        return array_merge([
            'kategori_fasilitas_id' => $this->kategori->id,
            'nama_fasilitas' => 'Gazebo Baru',
            'tipe_fasilitas' => 'sewa',
            'harga' => 50000,
            'stok' => 5,
            'deskripsi' => 'Gazebo untuk pengunjung',
            'status' => 'aktif',
        ], $data);
    }

    // TC-ADM-FAS-001
    public function test_tc_adm_fas_001_menampilkan_daftar_fasilitas()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->get(route('admin.fasilitas.index'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Fasilitas');
        $response->assertSee($fasilitas->nama_fasilitas);
        $response->assertSee('Fasilitas Umum');
    }

    // TC-ADM-FAS-002
    public function test_tc_adm_fas_002_menampilkan_tombol_aksi_fasilitas()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->get(route('admin.fasilitas.index'));

        $response->assertStatus(200);
        $response->assertSee('modalEdit' . $fasilitas->id, false);
        $response->assertSee('confirmDelete', false);
        $response->assertSee('Tambah Fasilitas');
    }

    // TC-ADM-FAS-003
    public function test_tc_adm_fas_003_menampilkan_pesan_jika_data_kosong()
    {
        $response = $this->get(route('admin.fasilitas.index'));

        $response->assertStatus(200);
        $response->assertSee('Belum ada data.');
    }

    // TC-ADM-FAS-004
    public function test_tc_adm_fas_004_menampilkan_detail_fasilitas()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->get(
            route('admin.fasilitas.show', $fasilitas->id)
        );

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'nama_fasilitas' => 'Kolam Renang',
        ]);
    }

    // TC-ADM-FAS-005
    public function test_tc_adm_fas_005_menampilkan_pesan_data_tidak_ditemukan()
    {
        $response = $this->get(
            route('admin.fasilitas.show', 99999)
        );

        $response->assertStatus(404);
        $response->assertJson([
            'message' => 'Data tidak ditemukan',
        ]);
    }

    // TC-ADM-FAS-006
    public function test_tc_adm_fas_006_berhasil_menambahkan_fasilitas()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas()
        );

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Fasilitas berhasil ditambahkan');

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'Gazebo Baru',
        ]);
    }

    // TC-ADM-FAS-007
    public function test_tc_adm_fas_007_menambahkan_fasilitas_tanpa_harga()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas([
                'tipe_fasilitas' => 'informasi',
                'harga' => null,
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'Gazebo Baru',
            'harga' => null,
        ]);
    }

    // TC-ADM-FAS-008
    public function test_tc_adm_fas_008_menambahkan_fasilitas_tanpa_stok()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas([
                'tipe_fasilitas' => 'informasi',
                'stok' => null,
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'Gazebo Baru',
            'stok' => null,
        ]);
    }

    // TC-ADM-FAS-009
    public function test_tc_adm_fas_009_menambahkan_fasilitas_tipe_informasi()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas([
                'tipe_fasilitas' => 'informasi',
            ])
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'Gazebo Baru',
            'tipe_fasilitas' => 'informasi',
        ]);
    }

    // TC-ADM-FAS-010
    public function test_tc_adm_fas_010_gambar_boleh_tidak_diisi()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas()
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'Gazebo Baru',
            'gambar' => null,
        ]);
    }

    // TC-ADM-FAS-011
    public function test_tc_adm_fas_011_nama_fasilitas_kurang_dari_tiga_karakter()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas([
                'nama_fasilitas' => 'AB',
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fasilitas', [
            'nama_fasilitas' => 'AB',
        ]);
    }

    // TC-ADM-FAS-012
    public function test_tc_adm_fas_012_menolak_harga_negatif()
    {
        $response = $this->post(
            route('admin.fasilitas.store'),
            $this->dataFasilitas([
                'harga' => -1000,
            ])
        );

        $response->assertSessionHasErrors('harga');
    }

    // TC-ADM-FAS-013
    public function test_tc_adm_fas_013_berhasil_memperbarui_fasilitas()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'nama_fasilitas' => 'Gazebo Updated',
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Fasilitas berhasil diupdate');

        $this->assertDatabaseHas('fasilitas', [
            'id' => $fasilitas->id,
            'nama_fasilitas' => 'Gazebo Updated',
        ]);
    }

    // TC-ADM-FAS-014
    public function test_tc_adm_fas_014_memperbarui_fasilitas_tanpa_mengganti_gambar()
    {
        $fasilitas = $this->buatFasilitas([
            'gambar' => 'fasilitas/gambar-lama.jpg',
        ]);

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'nama_fasilitas' => 'Gazebo Updated',
            ])
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('fasilitas', [
            'id' => $fasilitas->id,
            'gambar' => 'fasilitas/gambar-lama.jpg',
        ]);
    }

    // TC-ADM-FAS-015
    public function test_tc_adm_fas_015_menolak_pembaruan_tanpa_harga()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'harga' => null,
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Harga wajib diisi untuk fasilitas sewa');
    }

    // TC-ADM-FAS-016
    // TC-ADM-FAS-016
public function test_tc_adm_fas_016_menolak_pembaruan_tanpa_stok()
{
    $fasilitas = $this->buatFasilitas();

    $response = $this->put(
        route('admin.fasilitas.update', $fasilitas->id),
        $this->dataFasilitas([
            'stok' => null,
        ])
    );

    $response->assertRedirect();
    $response->assertSessionHas(
        'error',
        'Stok wajib diisi untuk fasilitas sewa'
    );

    $this->assertDatabaseHas('fasilitas', [
        'id' => $fasilitas->id,
        'stok' => 10,
    ]);
}

    // TC-ADM-FAS-017
    public function test_tc_adm_fas_017_nama_fasilitas_kurang_dari_tiga_karakter()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'nama_fasilitas' => 'AB',
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }

    // TC-ADM-FAS-018
    public function test_tc_adm_fas_018_kategori_boleh_tidak_diisi()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'kategori_fasilitas_id' => null,
            ])
        );

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('fasilitas', [
            'id' => $fasilitas->id,
            'kategori_fasilitas_id' => null,
        ]);
    }

    // TC-ADM-FAS-019
    public function test_tc_adm_fas_019_menolak_harga_negatif_saat_pembaruan()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->put(
            route('admin.fasilitas.update', $fasilitas->id),
            $this->dataFasilitas([
                'harga' => -1000,
            ])
        );

        $response->assertSessionHasErrors('harga');
    }

    // TC-ADM-FAS-020
    public function test_tc_adm_fas_020_berhasil_menghapus_fasilitas()
    {
        $fasilitas = $this->buatFasilitas();

        $response = $this->delete(
            route('admin.fasilitas.destroy', $fasilitas->id)
        );

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Fasilitas berhasil dihapus');

        $this->assertDatabaseMissing('fasilitas', [
            'id' => $fasilitas->id,
        ]);
    }
}
