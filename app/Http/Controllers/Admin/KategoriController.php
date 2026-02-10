<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\LogAktivitas; // Tambahkan import ini!
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // 1. Menampilkan Daftar & Fitur Pencarian
    public function index(Request $request) 
    {
        $search = $request->get('search');
        
        $kategoris = Kategori::when($search, function($query) use ($search) {
            return $query->where('nama_kategori', 'like', "%$search%");
        })->latest()->get(); // Tambah latest() biar yang baru dibuat ada di atas

        return view('admin.kategori.index', compact('kategoris'));
    }

    // 2. Menyimpan Kategori Baru
    public function store(Request $request) 
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori,nama_kategori' // Tambah unique biar gak ganda
        ]);

        $kategori = Kategori::create($request->all());

        // CATAT LOG
        LogAktivitas::setLog('Tambah Kategori', 'Menambahkan kategori baru: ' . $kategori->nama_kategori);

        return redirect()->back()->with('success', 'Kategori berhasil ditambah!');
    }

    // 3. Update Kategori (Fitur Edit)
    public function update(Request $request, $id) 
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        $kategori = Kategori::findOrFail($id);
        $namaLama = $kategori->nama_kategori;
        $kategori->update($request->all());

    
        LogAktivitas::setLog('Update Kategori', "Mengubah kategori $namaLama menjadi " . $kategori->nama_kategori);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    // 4. Menghapus Kategori
    public function destroy($id) 
    {
        $kategori = Kategori::findOrFail($id);
        $namaKategori = $kategori->nama_kategori;
        
        $kategori->delete();

        LogAktivitas::setLog('Hapus Kategori', 'Menghapus kategori: ' . $namaKategori);
        
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}