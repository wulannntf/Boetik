<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'kode_pembayaran',
        'kode_penjualan',
        'tanggal_pembayaran',
        'jumlah_pembayaran',
        'metode_pembayaran'
    ];
}
