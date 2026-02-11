<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // Penting: Import Model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Penting: Untuk keamanan password

class UserController extends Controller
{
    /**
     * Menampilkan daftar user
     */
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan form tambah user
     */
    public function create()
    {
        return view('admin.users.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255|unique:users',
        'password' => 'required|string|min:8',
        'role'     => 'required|in:admin,petugas,peminjam',
    ]);

    User::create([
        'username' => $request->username,
        // TAMBAHKAN BARIS INI: 
        // Bikin email palsu pakai username biar database nggak marah
        'email'    => $request->username . '@mail.com', 
        'password' => Hash::make($request->password),
        'role'     => $request->role,
    ]);

    return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
}
    /**
     * Menampilkan form edit user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mengupdate data user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $id . ',id_user',
            'role'     => 'required|in:admin,petugas,peminjam',
        ]);

        $data = [
            'username' => $request->username,
            'role'     => $request->role,
        ];

        // Jika password diisi, baru update passwordnya
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Mencegah admin menghapus dirinya sendiri (opsional tapi bagus)
        if ($user->id_user == auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}