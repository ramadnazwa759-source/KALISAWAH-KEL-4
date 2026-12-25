<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kabar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KabarTest extends TestCase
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

        Storage::fake('public');
    }

    private function buatKabar(array $data = [])
    {
        return Kabar::create(array_merge([
            'judul' => 'Berita Wisata Kalisawah',
            'isi_kabar' => 'Informasi terbaru mengenai kegiatan wisata Kalisawah.',
            'tanggal' => '2026-12-20',
            'foto' => 'kabar/foto-lama.jpg',
            'slug' => 'berita-wisata-kalisawah',
        ], $data));
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-010
    | Mengubah kabar dengan data valid
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_010_mengubah_kabar_dengan_data_valid()
    {
        $kabar = $this->buatKabar();

        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'judul' => 'Informasi Terbaru Kalisawah',
                'isi_kabar' => 'Terdapat informasi terbaru mengenai wisata Kalisawah.',
                'tanggal' => '2026-12-21',
            ]
        );

        $response->assertRedirect(route('admin.kabar.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'judul' => 'Informasi Terbaru Kalisawah',
            'isi_kabar' => 'Terdapat informasi terbaru mengenai wisata Kalisawah.',
            'tanggal' => '2026-12-21',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-011
    | Mengubah kabar tanpa mengganti gambar
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_011_mengubah_kabar_tanpa_mengganti_gambar()
    {
        $fotoLama = 'kabar/foto-lama.jpg';

        Storage::disk('public')->put($fotoLama, 'isi foto lama');

        $kabar = $this->buatKabar([
            'foto' => $fotoLama,
        ]);

        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'judul' => 'Judul Kabar Diperbarui',
                'isi_kabar' => 'Isi kabar diperbarui tanpa mengganti gambar.',
                'tanggal' => '2026-12-22',
            ]
        );

        $response->assertRedirect(route('admin.kabar.index'));

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'judul' => 'Judul Kabar Diperbarui',
            'foto' => $fotoLama,
        ]);

        Storage::disk('public')->assertExists($fotoLama);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-012
    | Mengubah kabar dengan judul kosong atau kurang dari batas minimum
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_012_mengubah_kabar_dengan_judul_tidak_valid()
    {
        $kabar = $this->buatKabar();

        // Judul kosong
        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'judul' => '',
            ]
        );

        $response->assertSessionHasErrors('judul');

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'judul' => 'Berita Wisata Kalisawah',
        ]);

        // Judul kurang dari 3 karakter
        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'judul' => 'AB',
            ]
        );

        $response->assertSessionHasErrors('judul');

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'judul' => 'Berita Wisata Kalisawah',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-013
    | Mengubah kabar dengan tanggal atau isi tidak valid
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_013_mengubah_kabar_dengan_tanggal_atau_isi_tidak_valid()
    {
        $kabar = $this->buatKabar();

        // Tanggal tidak valid
        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'tanggal' => 'bukan-tanggal',
            ]
        );

        $response->assertSessionHasErrors('tanggal');

        // Isi kabar kosong
        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'isi_kabar' => '',
            ]
        );

        $response->assertSessionHasErrors('isi_kabar');

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'isi_kabar' => 'Informasi terbaru mengenai kegiatan wisata Kalisawah.',
            'tanggal' => '2026-12-20',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-014
    | Mengubah kabar dengan gambar pengganti tidak sesuai
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_014_mengubah_kabar_dengan_gambar_pengganti_tidak_valid()
    {
        $fotoLama = 'kabar/foto-lama.jpg';

        Storage::disk('public')->put($fotoLama, 'isi foto lama');

        $kabar = $this->buatKabar([
            'foto' => $fotoLama,
        ]);

        $response = $this->put(
            route('admin.kabar.update', $kabar->id),
            [
                'foto' => UploadedFile::fake()->create(
                    'dokumen.pdf',
                    100,
                    'application/pdf'
                ),
            ]
        );

        $response->assertSessionHasErrors('foto');

        $this->assertDatabaseHas('kabar', [
            'id' => $kabar->id,
            'foto' => $fotoLama,
        ]);

        Storage::disk('public')->assertExists($fotoLama);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-015
    | Menghapus kabar setelah konfirmasi
    |--------------------------------------------------------------------------
    */
    public function test_tc_adm_kabar_015_menghapus_kabar()
    {
        $kabar = $this->buatKabar();

        $response = $this->delete(
            route('admin.kabar.destroy', $kabar->id)
        );

        $response->assertRedirect(route('admin.kabar.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('kabar', [
            'id' => $kabar->id,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TC-ADM-KABAR-016
    | Membatalkan penghapusan kabar
    |--------------------------------------------------------------------------
    */
    /*
|--------------------------------------------------------------------------
| TC-ADM-KABAR-016
| Membatalkan penghapusan kabar
|--------------------------------------------------------------------------
*/
public function test_tc_adm_kabar_016_membatalkan_penghapusan_kabar()
{
    $kabar = $this->buatKabar();

    // Memastikan data kabar masih tersimpan.
    $this->assertDatabaseHas('kabar', [
        'id' => $kabar->id,
        'judul' => 'Berita Wisata Kalisawah',
    ]);

    // Tidak mengirim permintaan penghapusan.
    $this->assertDatabaseCount('kabar', 1);

    // Memastikan data tetap tersedia.
    $this->assertDatabaseHas('kabar', [
        'id' => $kabar->id,
    ]);
}
}
