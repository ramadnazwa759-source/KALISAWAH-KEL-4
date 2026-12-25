<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $id = DB::table('users')->insertGetId([
            'name' => 'Admin Testing',
            'email' => 'admin.testing@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ], 'id_user');

        $this->admin = User::findOrFail($id);
    }

    // TC-ADM-AUTH-001
    public function test_tc_adm_auth_001_login_admin_dengan_kredensial_valid()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin.testing@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($this->admin);
    }

    // TC-ADM-AUTH-002
    public function test_tc_adm_auth_002_login_admin_dengan_password_salah()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin.testing@example.com',
            'password' => 'passwordsalah',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas(
            'error',
            'Email atau password salah'
        );

        $this->assertGuest();

        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    // TC-ADM-AUTH-003
    public function test_tc_adm_auth_003_login_admin_dengan_email_tidak_terdaftar()
    {
        $response = $this->post('/admin/login', [
            'email' => 'tidakterdaftar@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas(
            'error',
            'Email atau password salah'
        );

        $this->assertGuest();

        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    // TC-ADM-AUTH-004
    public function test_tc_adm_auth_004_login_admin_dengan_formulir_kosong()
    {
        $response = $this->post('/admin/login', []);

        $response->assertRedirect();
        $response->assertSessionHas(
            'error',
            'Email atau password salah'
        );

        $this->assertGuest();

        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/login');
    }

    // TC-ADM-AUTH-005
    public function test_tc_adm_auth_005_logout_admin()
    {
        $this->actingAs($this->admin);

        $response = $this->post('/admin/logout');

        $response->assertRedirect('/admin/login');

        $this->assertGuest();
    }

    // TC-ADM-AUTH-006
    public function test_tc_adm_auth_006_mengakses_dashboard_setelah_logout()
    {
        $this->actingAs($this->admin);

        $this->post('/admin/logout')
            ->assertRedirect('/admin/login');

        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');

        $this->assertGuest();
    }
}
