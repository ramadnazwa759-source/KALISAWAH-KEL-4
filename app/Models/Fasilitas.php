<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'kategori_fasilitas_id',
        'nama_fasilitas',
        'tipe_fasilitas',
        'harga',
        'stok',
        'deskripsi',
        'gambar',
        'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(
            KategoriFasilitas::class,
            'kategori_fasilitas_id'
        );
    }

    public function paketFasilitas()
    {
        return $this->hasMany(
            PaketFasilitas::class,
            'fasilitas_id'
        );
    }

    public function bookingFasilitas()
    {
        return $this->hasMany(
            BookingFasilitas::class,
            'fasilitas_id'
        );
    }

    public function paketWisata()
    {
        return $this->belongsToMany(
            PaketWisata::class,
            'paket_fasilitas',
            'fasilitas_id',
            'paket_wisata_id'
        )->withPivot('jumlah', 'keterangan');
    }
}
