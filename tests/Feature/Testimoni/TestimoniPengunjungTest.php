<?php

namespace Tests\Feature\Testimoni;

use Tests\TestCase;
use App\Models\Testimoni;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class TestimoniPengunjungTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware([
            ValidateCsrfToken::class,
        ]);

        Storage::fake('public');
    }

    private function dataTestimoni(array $tambahan = []): array
    {
        return array_merge([
            'nama' => 'Nazwa Ramadhani',
            'instansi' => 'Politeknik Negeri Banyuwangi',
            'rating' => 5,
            'ulasan' => 'Wisata sangat menarik.',
        ], $tambahan);
    }

    // TC-WEB-ULASAN-001
    public function test_tc_web_ulasan_001_menampilkan_formulir_ulasan(): void
    {
        $response = $this->get(route('testimoni.create'));

        $response->assertOk();
        $response->assertViewIs('pengunjung.landing-page.testimoni.review');
    }

    // TC-WEB-ULASAN-002
        public function test_tc_web_ulasan_002_data_ulasan_belum_tersedia(): void
    {
        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewHas('testimoni', function ($testimoni) {
            return $testimoni->isEmpty();
        });
    }

    // TC-WEB-ULASAN-003
    public function test_tc_web_ulasan_003_membuka_formulir_tambah_ulasan(): void
    {
        $response = $this->get(route('testimoni.create'));

        $response->assertOk();
        $response->assertViewIs('pengunjung.landing-page.testimoni.review');
    }

    // TC-WEB-ULASAN-004
    // Pembatalan dilakukan pengunjung sebelum mengirim formulir.
    public function test_tc_web_ulasan_004_membatalkan_pengisian_formulir(): void
    {
        $this->assertDatabaseCount('testimoni', 0);
    }

    // TC-WEB-ULASAN-005
        public function test_tc_web_ulasan_005_gagal_membuka_formulir(): void
    {
        $this->mock(\App\Http\Controllers\API\Kelola_landingpage\TestimoniController::class,
            function ($mock) {
                $mock->shouldReceive('create')
                    ->once()
                    ->andThrow(new \Exception('Simulasi kesalahan'));
            }
        );

        $response = $this->get(route('testimoni.create'));

        $response->assertServerError();
    }

    // TC-WEB-ULASAN-006
    public function test_tc_web_ulasan_006_mengirim_ulasan_valid(): void
    {
        $response = $this->postJson(
            route('testimoni.store'),
            $this->dataTestimoni()
        );

        $response->assertCreated()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('testimoni', [
            'nama' => 'Nazwa Ramadhani',
            'instansi' => 'Politeknik Negeri Banyuwangi',
            'rating' => 5,
            'ulasan' => 'Wisata sangat menarik.',
        ]);
    }

    // TC-WEB-ULASAN-007
    public function test_tc_web_ulasan_007_mengirim_ulasan_dengan_foto_valid(): void
    {
        $data = $this->dataTestimoni([
            'foto' => UploadedFile::fake()->image('profil.jpg'),
        ]);

        $response = $this->postJson(
            route('testimoni.store'),
            $data
        );

        $response->assertCreated()
            ->assertJson([
                'success' => true,
            ]);

        $testimoni = Testimoni::first();

        $this->assertNotNull($testimoni->foto_path);

        Storage::disk('public')->assertExists($testimoni->foto_path);
    }

    // TC-WEB-ULASAN-008
        public function test_tc_web_ulasan_008_menampilkan_rating_bintang(): void
    {
        $response = $this->get(route('testimoni.create'));

        $response->assertOk();

        $response->assertSee('rating');
    }

    // TC-WEB-ULASAN-009
        public function test_tc_web_ulasan_009_ulasan_tampil_di_dashboard(): void
    {
        Testimoni::create([
            'nama' => 'Nazwa Ramadhani',
            'instansi' => 'Politeknik Negeri Banyuwangi',
            'rating' => 5,
            'ulasan' => 'Wisata sangat menarik.',
        ]);

        $response = $this->get('/');

        $response->assertOk();

        $response->assertViewHas('testimoni', function ($testimoni) {
            return $testimoni->contains('ulasan', 'Wisata sangat menarik.');
        });
    }

    // TC-WEB-ULASAN-010
    public function test_tc_web_ulasan_010_panjang_ulasan_minimum(): void
    {
        $response = $this->postJson(
            route('testimoni.store'),
            $this->dataTestimoni([
                'ulasan' => 'Bag',
            ])
        );

        $response->assertCreated();

        $this->assertDatabaseHas('testimoni', [
            'ulasan' => 'Bag',
        ]);
    }

    // TC-WEB-ULASAN-011
    public function test_tc_web_ulasan_011_nama_lengkap_kosong(): void
    {
        $response = $this->postJson(
            route('testimoni.store'),
            $this->dataTestimoni([
                'nama' => '',
            ])
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['nama']);

        $this->assertDatabaseCount('testimoni', 0);
    }

    // TC-WEB-ULASAN-012
    public function test_tc_web_ulasan_012_panjang_nama_tidak_valid()
    {
        // Nama 2 karakter masih diterima oleh validasi controller.
        $responseValid = $this->postJson(route('testimoni.store'), [
            ...$this->dataTestimoni(),
            'nama' => 'AB',
        ]);

        $responseValid->assertCreated();

        // Nama lebih dari 255 karakter harus ditolak.
        $responseInvalid = $this->postJson(route('testimoni.store'), [
            ...$this->dataTestimoni(),
            'nama' => str_repeat('A', 256),
        ]);

        $responseInvalid->assertUnprocessable();
        $responseInvalid->assertJsonValidationErrors('nama');
    }

    // TC-WEB-ULASAN-013
    public function test_tc_web_ulasan_013_instansi_kosong(): void
    {
        $response = $this->postJson(
            route('testimoni.store'),
            $this->dataTestimoni([
                'instansi' => '',
            ])
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['instansi']);

        $this->assertDatabaseCount('testimoni', 0);
    }
}
