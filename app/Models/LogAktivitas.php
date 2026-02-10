<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    use HasFactory;

    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log'; // Sesuai ERD lo
    
    // Matikan timestamps default kalau lo cuma mau pake 'tanggal_aktivitas' dari ERD
    public $timestamps = true; 

    protected $fillable = [
        'id_user', 
        'aktivitas', 
        'deskripsi', 
        'tanggal_aktivitas'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    
    public static function setLog($aksi, $ket)
    {
        return self::create([
            'id_user' => auth()->id(), 
            'aktivitas' => $aksi,
            'deskripsi' => $ket,
            'tanggal_aktivitas' => now(), 
        ]);
    }
}