
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->enum('status_pembayaran', [
                'belum_bayar',
                'dp',
                'lunas',
                'menunggu_verifikasi'
            ])->default('belum_bayar')->change();
        });
    }

    public function down(): void
    {
        Schema::table('booking', function (Blueprint $table) {
            $table->enum('status_pembayaran', [
                'belum_bayar',
                'dp',
                'lunas'
            ])->default('belum_bayar')->change();
        });
    }
};
