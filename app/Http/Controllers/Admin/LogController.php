<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas; 
use Illuminate\Http\Request;

class LogController extends Controller
{
   public function index(Request $request)
{
    // Mengambil log dengan relasi user, diurutkan dari yang terbaru
    $query = LogAktivitas::with('user')->latest(); 

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            // Cari berdasarkan kolom aktivitas atau deskripsi
            $q->where('aktivitas', 'like', '%' . $search . '%')
              ->orWhere('deskripsi', 'like', '%' . $search . '%')
              // Cari berdasarkan nama user yang melakukan aktivitas
              ->orWhereHas('user', function($userQuery) use ($search) {
                  $userQuery->where('username', 'like', '%' . $search . '%');
              });
        });
    }

    $logs = $query->paginate(10)->withQueryString(); // withQueryString biar paginationnya nggak error pas di-search

    return view('admin.log.index', compact('logs'));
}
}