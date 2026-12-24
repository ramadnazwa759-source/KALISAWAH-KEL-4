<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PemilikSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('PEMILIK_EMAIL');
        $password = env('PEMILIK_PASSWORD');

        if (!$email || !$password) {
            $this->command->warn('PemilikSeeder dilewati karena konfigurasi PEMILIK_EMAIL atau PEMILIK_PASSWORD belum tersedia.');
            return;
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Owner Kalisawah',
                'password' => Hash::make($password),
                'role' => 'pemilik'
            ]
        );
    }
}
