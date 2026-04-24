<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    use HasFactory;

    protected $table = 'alat'; 

    // Memberitahu Laravel bahwa primary key bukan bernama 'id'
    protected $primaryKey = 'id_alat'; 

    // Jika id_alat adalah Auto Increment (AI)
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

    /**
     * Relasi ke Peminjaman
     */
    public function peminjaman()
    {
        // Parameter: ModelTarget, ForeignKey_di_tabel_peminjaman, LocalKey_di_tabel_ini
        return $this->hasMany(Peminjaman::class, 'id_alat', 'id_alat');
    }
}