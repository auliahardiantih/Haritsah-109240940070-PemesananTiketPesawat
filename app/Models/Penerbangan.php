<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbangan extends Model
{
    protected $fillable = [
        'kode_penerbangan', 'maskapai', 'asal', 'tujuan', 'kota_tujuan',
        'waktu_berangkat', 'waktu_tiba', 'harga', 'sisa_kursi',
        'gambar_destinasi', 'aksen_warna'
    ];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'waktu_tiba' => 'datetime',
    ];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
}