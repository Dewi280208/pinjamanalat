<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        // Data sementara untuk tes
        $alats = [
            ['nama' => 'Mikroskop Binokuler', 'kategori' => 'Lab Biologi', 'status' => 'Tersedia'],
            ['nama' => 'Solder Listrik', 'kategori' => 'Bengkel', 'status' => 'Dipinjam'],
        ];

        return view('peminjam.alat.index', compact('alats'));
    }
}