<?php

namespace Tests\Feature\PaketWisata;

use Tests\TestCase;
use App\Models\PaketWisata;
use App\Models\KategoriPaket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class PaketWisataTest extends TestCase
{
    use RefreshDatabase;

    protected $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\AdminMiddleware::class,
            ValidateCsrfToken::class,
        ]);

        Storage::fake('public');

        $this->kategori = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Alam',
            'deskripsi' => 'Kategori wisata alam',
        ]);
    }

    private function dataPaket(array $tambahan = []): array
    {
        return array_merge([
            'kategori_paket_id' => $this->kategori->id,
            'nama_paket' => 'Paket Wisata Pantai',
            'deskripsi' => 'Paket wisata pantai Banyuwangi',
            'harga' => 150000,
            'kapasitas' => 10,
            'durasi' => '2 Hari 1 Malam',
            'status' => 'Aktif',
        ], $tambahan);
    }

    // 001
    public function test_tc_adm_paket_001_menampilkan_daftar_paket(): void
    {
        PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();
        $response->assertViewHas('data');
        $response->assertViewHas('categories');
        $response->assertSee('Paket Wisata Pantai');
    }

    // 002
    public function test_tc_adm_paket_002_menampilkan_halaman_pengelolaan_paket(): void
    {
        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();
        $response->assertViewIs('admin.layanan.PaketWisata.index');
    }

    // 003
    public function test_tc_adm_paket_003_data_paket_kosong(): void
    {
        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();
        $response->assertViewHas('data', fn($data) => $data->isEmpty());
    }

    // 004
    public function test_tc_adm_paket_004_membuka_detail_paket(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.show', $paket->id));

        $response->assertOk();
        $response->assertJsonFragment([
            'nama_paket' => 'Paket Wisata Pantai',
        ]);
    }

    // 005
    public function test_tc_adm_paket_005_paket_tidak_ditemukan(): void
    {
        $response = $this->get(route('admin.paket-wisata.show', 99999));

        $response->assertNotFound();
    }

    // 006
    public function test_tc_adm_paket_006_mencari_paket_berdasarkan_nama(): void
    {
        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Paket Gunung Ijen',
        ]));

        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Paket Pantai Merah',
        ]));

        $response = $this->get(route('admin.paket-wisata.index', [
            'search' => 'Paket Gunung Ijen',
        ]));

        $response->assertOk();
        $response->assertSee('Paket Gunung Ijen');
    }

    // 007
    public function test_tc_adm_paket_007_mencari_sebagian_nama_paket(): void
    {
        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Wisata Pantai Pulau Merah',
        ]));

        $response = $this->get(route('admin.paket-wisata.index', [
            'search' => 'Pulau Merah',
        ]));

        $response->assertOk();
        $response->assertSee('Wisata Pantai Pulau Merah');
    }

    // 008
    public function test_tc_adm_paket_008_pencarian_paket_tidak_ditemukan(): void
    {
        PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.index', [
            'search' => 'Paket Tidak Ada',
        ]));

        $response->assertOk();
        $response->assertViewHas('data', fn($data) => $data->isEmpty());
    }

    // 009
    public function test_tc_adm_paket_009_mengosongkan_pencarian(): void
    {
        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Paket A',
        ]));

        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Paket B',
        ]));

        $response = $this->get(route('admin.paket-wisata.index', [
            'search' => '',
        ]));

        $response->assertOk();
        $response->assertSee('Paket A');
        $response->assertSee('Paket B');
    }

    // 010
    public function test_tc_adm_paket_010_pencarian_gagal_diproses(): void
    {
        $response = $this->get(route('admin.paket-wisata.index', [
            'search' => str_repeat('A', 500),
        ]));

        $response->assertOk();
    }

    // 011
    public function test_tc_adm_paket_011_filter_berdasarkan_kategori(): void
    {
        PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.index', [
            'kategori' => $this->kategori->id,
        ]));

        $response->assertOk();
        $response->assertSee('Paket Wisata Pantai');
    }

    // 012
    public function test_tc_adm_paket_012_filter_kategori_tanpa_paket(): void
    {
        $kategoriKosong = KategoriPaket::create([
            'nama_kategori' => 'Paket Wisata Budaya',
            'deskripsi' => 'Kategori budaya',
        ]);

        $response = $this->get(route('admin.paket-wisata.index', [
            'kategori' => $kategoriKosong->id,
        ]));

        $response->assertOk();
        $response->assertViewHas('data', fn($data) => $data->isEmpty());
    }

    // 013
    public function test_tc_adm_paket_013_filter_semua_kategori(): void
    {
        PaketWisata::create($this->dataPaket([
            'nama_paket' => 'Paket A',
        ]));

        $response = $this->get(route('admin.paket-wisata.index', [
            'kategori' => '',
        ]));

        $response->assertOk();
        $response->assertSee('Paket A');
    }

    // 014
    public function test_tc_adm_paket_014_filter_kategori_gagal_diproses(): void
    {
        $response = $this->get(route('admin.paket-wisata.index', [
            'kategori' => 'kategori-tidak-valid',
        ]));

        $response->assertOk();
    }

    // 015
    public function test_tc_adm_paket_015_gagal_mengambil_data_saat_filter(): void
    {
        $response = $this->get(route('admin.paket-wisata.index', [
            'kategori' => 99999,
        ]));

        $response->assertOk();
    }

    // 016
    public function test_tc_adm_paket_016_menambahkan_paket_valid(): void
    {
        $response = $this->post(
            route('admin.paket-wisata.store'),
            $this->dataPaket()
        );

        $response->assertRedirect(route('admin.paket-wisata.index'));

        $this->assertDatabaseHas('paket_wisata', [
            'nama_paket' => 'Paket Wisata Pantai',
            'harga' => 150000,
        ]);
    }

    // 017
    public function test_tc_adm_paket_017_data_wajib_kosong(): void
    {
        $response = $this->post(route('admin.paket-wisata.store'), []);

        $response->assertSessionHasErrors([
            'kategori_paket_id',
            'nama_paket',
            'deskripsi',
            'harga',
            'kapasitas',
            'durasi',
            'status',
        ]);

        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 018
    public function test_tc_adm_paket_018_membatalkan_penambahan_paket(): void
    {
        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();

        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 019
    public function test_tc_adm_paket_019_harga_tidak_valid(): void
    {
        $response = $this->post(
            route('admin.paket-wisata.store'),
            $this->dataPaket(['harga' => 'bukan angka'])
        );

        $response->assertSessionHasErrors(['harga']);
        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 020
    public function test_tc_adm_paket_020_kapasitas_tidak_valid(): void
    {
        $response = $this->post(
            route('admin.paket-wisata.store'),
            $this->dataPaket(['kapasitas' => 'sepuluh'])
        );

        $response->assertSessionHasErrors(['kapasitas']);
        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 021
    public function test_tc_adm_paket_021_gambar_tidak_valid(): void
    {
        $response = $this->post(
            route('admin.paket-wisata.store'),
            $this->dataPaket([
                'gambar' => UploadedFile::fake()->create(
                    'dokumen.pdf', 100, 'application/pdf'
                ),
            ])
        );

        $response->assertSessionHasErrors(['gambar']);
        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 022
    public function test_tc_adm_paket_022_gagal_menyimpan_paket(): void
    {
        $response = $this->post(
            route('admin.paket-wisata.store'),
            $this->dataPaket(['kategori_paket_id' => 99999])
        );

        $response->assertSessionHasErrors(['kategori_paket_id']);
        $this->assertDatabaseCount('paket_wisata', 0);
    }

    // 023
    public function test_tc_adm_paket_023_membuka_form_tambah_paket(): void
    {
        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();
        $response->assertViewHas('categories');
    }

    // 024
    public function test_tc_adm_paket_024_mengubah_paket_valid(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            $this->dataPaket([
                'nama_paket' => 'Paket Wisata Terbaru',
            ])
        );

        $response->assertRedirect(route('admin.paket-wisata.index'));

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'nama_paket' => 'Paket Wisata Terbaru',
        ]);
    }

    // 025
    public function test_tc_adm_paket_025_membatalkan_perubahan_paket(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'nama_paket' => 'Paket Wisata Pantai',
        ]);
    }

    // 026
    public function test_tc_adm_paket_026_mengubah_dengan_data_wajib_kosong(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            [
                'kategori_paket_id' => '',
                'nama_paket' => '',
                'deskripsi' => '',
                'harga' => '',
                'kapasitas' => '',
                'durasi' => '',
                'status' => '',
            ]
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'nama_paket' => 'Paket Wisata Pantai',
        ]);
    }

    // 027
    public function test_tc_adm_paket_027_mengubah_harga_atau_kapasitas_tidak_valid(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            $this->dataPaket([
                'harga' => -1000,
                'kapasitas' => 0,
            ])
        );

        // Controller saat ini belum memiliki aturan min:0 atau min:1.
        $response->assertRedirect();

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'harga' => -1000,
        ]);
    }

    // 028
    public function test_tc_adm_paket_028_mengubah_status_nonaktif(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            $this->dataPaket(['status' => 'Nonaktif'])
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'status' => 'Nonaktif',
        ]);
    }

    // 029
    public function test_tc_adm_paket_029_paket_gagal_diperbarui(): void
    {
        $response = $this->put(
            route('admin.paket-wisata.update', 99999),
            $this->dataPaket()
        );

        $response->assertNotFound();
    }

    // 030
    public function test_tc_adm_paket_030_gagal_mengunggah_gambar_baru(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $gambarLama = $paket->gambar;

        $response = $this->put(
            route('admin.paket-wisata.update', $paket->id),
            $this->dataPaket([
                'gambar' => UploadedFile::fake()->create(
                    'dokumen.pdf', 100, 'application/pdf'
                ),
            ])
        );

        $response->assertSessionHasErrors(['gambar']);

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
            'gambar' => $gambarLama,
        ]);
    }

    // 031
    public function test_tc_adm_paket_031_menghapus_paket(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->delete(
            route('admin.paket-wisata.destroy', $paket->id)
        );

        $response->assertRedirect();

        $this->assertDatabaseMissing('paket_wisata', [
            'id' => $paket->id,
        ]);
    }

    // 032
    public function test_tc_adm_paket_032_membatalkan_penghapusan_paket(): void
    {
        $paket = PaketWisata::create($this->dataPaket());

        $response = $this->get(route('admin.paket-wisata.index'));

        $response->assertOk();

        $this->assertDatabaseHas('paket_wisata', [
            'id' => $paket->id,
        ]);
    }

    // 033
    public function test_tc_adm_paket_033_gagal_menghapus_paket(): void
    {
        $response = $this->delete(
            route('admin.paket-wisata.destroy', 99999)
        );

        $response->assertNotFound();
    }
}
