<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman'; // Nama tabel harus pas 'peminjaman'
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user',
        'id_alat',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status'
    ];
}