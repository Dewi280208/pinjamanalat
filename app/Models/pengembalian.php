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

    // Relasi ke Peminjaman
    public function peminjaman() {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    // Relasi ke Petugas yang memproses
    public function petugas() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}