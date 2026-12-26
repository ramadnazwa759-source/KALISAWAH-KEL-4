<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Testimoni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UlasanIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * IT-10 Skenario 1:
     * Pengunjung mengirim ulasan valid dengan foto.
     */
    public function test_pengunjung_mengirim_ulasan_valid_dengan_foto(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/testimoni', [
            'nama' => 'Pengunjung Pengujian',
            'instansi' => 'Politeknik Negeri Banyuwangi',
            'rating' => 5,
            'ulasan' => 'Tempat wisata sangat menarik dan menyenangkan.',
            'foto' => UploadedFile::fake()->image('pengunjung.png'),
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Review berhasil dikirim dan menunggu moderasi admin.',
            ]);

        $testimoni = Testimoni::where(
            'nama',
            'Pengunjung Pengujian'
        )->first();

        $this->assertNotNull($testimoni);

        $this->assertDatabaseHas('testimoni', [
            'nama' => 'Pengunjung Pengujian',
            'instansi' => 'Politeknik Negeri Banyuwangi',
            'rating' => 5,
        ]);

        Storage::disk('public')->assertExists($testimoni->foto_path);

        // Memastikan halaman utama dapat dibuka.
        $halamanUtama = $this->get('/');

        $halamanUtama->assertStatus(200);
    }

    /**
     * IT-10 Skenario 2:
     * Pengunjung mengirim ulasan tanpa instansi.
     */
    public function test_pengunjung_tidak_dapat_mengirim_ulasan_tanpa_instansi(): void
    {
        Storage::fake('public');

        $response = $this->postJson('/testimoni', [
            'nama' => 'Pengunjung Pengujian',
            'instansi' => '',
            'rating' => 5,
            'ulasan' => 'Tempat wisata sangat menarik.',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['instansi']);

        $this->assertDatabaseMissing('testimoni', [
            'nama' => 'Pengunjung Pengujian',
        ]);

        $this->assertDatabaseCount('testimoni', 0);
    }
}
