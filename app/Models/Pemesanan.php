<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $fillable = [
        'penerbangan_id',
        'kode_booking',
        'nama_penumpang',
        'email_penumpang',
        'no_hp',
        'jumlah_kursi',
        'total_bayar',
        'status',
    ];

    public function penerbangan()
    {
        return $this->belongsTo(Penerbangan::class);
    }
}