<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat'; 
    protected $primaryKey = 'id_alat'; 
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_alat', 
        'id_kategori', 
        'stok', 
        'status', 
        'gambar',
        'deskripsi'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Tambahkan relasi ini untuk memudahkan pelacakan peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_alat', 'id_alat');
    }
}