<?php

namespace Tests\Feature\IntegrationTesting;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PanduanBookingTest extends TestCase
{
    use RefreshDatabase;

    // IT-02: Integrasi navigasi Panduan Booking

    // TC-WEB-PANDUAN-005
    public function test_it_02_navigasi_tombol_panduan_booking(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('/panduan-booking');
        
        $responsePanduan = $this->get('/panduan-booking');

        $responsePanduan->assertOk();
    }

    // TC-WEB-PANDUAN-012
    public function test_it_02_url_panduan_booking_tidak_valid(): void
    {
        $response = $this->get('/panduan-booking-tidak-valid');

        $response->assertNotFound();
    }
}