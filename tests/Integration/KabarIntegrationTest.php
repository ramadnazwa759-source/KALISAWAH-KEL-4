<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Kabar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class KabarIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-09 Skenario 1:
     * Admin menambahkan kabar valid,
     * kemudian pengunjung membuka daftar dan detail kabar.
     */
    public function test_admin_menambahkan_kabar_dan_tampil_di_halaman_pengunjung(): void
    {
        Storage::fake('public');

        // Membuat akun admin
        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminkabar@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        // Admin menambahkan kabar
        $response = $this->from('/admin/kabar')
            ->post(route('admin.kabar.store'), [
                'judul' => 'Kegiatan Outbound Kalisawah',
                'isi_kabar' => 'Kegiatan outbound berlangsung dengan lancar.',
                'tanggal' => '2026-12-26',
                'foto' => UploadedFile::fake()->image('kabar.png'),
            ]);

        $response->assertRedirect(route('admin.kabar.index'));
        $response->assertSessionHas('success');

        // Memastikan data tersimpan
        $kabar = Kabar::where(
            'judul',
            'Kegiatan Outbound Kalisawah'
        )->first();

        $this->assertNotNull($kabar);

        $this->assertDatabaseHas('kabar', [
            'judul' => 'Kegiatan Outbound Kalisawah',
            'slug' => 'kegiatan-outbound-kalisawah',
        ]);

        // Memastikan foto tersimpan
        Storage::disk('public')->assertExists($kabar->foto);

        // Pengunjung membuka daftar kabar
        $daftarKabar = $this->get('/kabar');

        $daftarKabar->assertStatus(200);
        $daftarKabar->assertSee('Kegiatan Outbound Kalisawah');

        // Pengunjung membuka detail kabar
        $detailKabar = $this->get(
            '/kabar/' . $kabar->slug
        );

        $detailKabar->assertStatus(200);
        $detailKabar->assertSee('Kegiatan Outbound Kalisawah');
        $detailKabar->assertSee(
            'Kegiatan outbound berlangsung dengan lancar.'
        );
    }

    /**
     * IT-09 Skenario 2:
     * Admin mengirim kabar dengan judul kosong.
     */
    public function test_admin_tidak_dapat_menambahkan_kabar_dengan_judul_kosong(): void
    {
        Storage::fake('public');

        // Membuat akun admin
        $admin = new User();

        $admin->forceFill([
            'name' => 'Admin Pengujian',
            'email' => 'adminkabarkosong@gmail.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ])->save();

        $this->actingAs($admin);

        // Admin mengirim data dengan judul kosong
        $response = $this->from('/admin/kabar')
            ->post(route('admin.kabar.store'), [
                'judul' => '',
                'isi_kabar' => 'Isi kabar tanpa judul.',
                'tanggal' => '2026-12-26',
                'foto' => UploadedFile::fake()->image('kabar.png'),
            ]);

        // Memastikan validasi menolak judul kosong
        $response->assertRedirect('/admin/kabar');
        $response->assertSessionHasErrors('judul');

        // Memastikan data tidak tersimpan
        $this->assertDatabaseMissing('kabar', [
            'isi_kabar' => 'Isi kabar tanpa judul.',
        ]);
    }
}
