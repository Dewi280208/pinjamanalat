<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    protected $fillable = [
        'id_peminjaman',
        'id_user',
        'tanggal_dikembalikan',
        'terlambat',
        'denda',
        'jumlah_kembali'
    ];
}