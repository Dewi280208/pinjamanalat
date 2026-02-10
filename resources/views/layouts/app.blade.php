<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AlatTools') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex"> {{-- Flexbox untuk Sidebar & Konten --}}
            
            <div class="w-64 bg-slate-900 text-white min-h-screen shadow-lg">
                <div class="p-6 text-2xl font-bold border-b border-slate-700 flex items-center gap-2">
                    <i class="fas fa-tools text-blue-500"></i> AlatTools
                </div>
                
                <nav class="mt-4 px-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center py-3 px-4 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600' : '' }}">
                        <i class="fas fa-chart-line w-6 text-center mr-2"></i> Dashboard
                    </a>

                    {{-- MENU KHUSUS ADMIN --}}
                    @if(Auth::user()->role == 'admin')
                        <div class="text-xs uppercase text-gray-500 px-4 mt-6 mb-2">Menu Master</div>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-users-cog w-6 text-center mr-2"></i> Kelola Pengguna
                        </a>
                        <a href="{{ route('admin.alat.index') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-box w-6 text-center mr-2"></i> Daftar Alat
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-tags w-6 text-center mr-2"></i> Kelola Kategori
                        </a>
                        <a href="{{ route('admin.log') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-history w-6 text-center mr-2"></i> Log Aktivitas
                        </a>
                    @endif

                    {{-- MENU KHUSUS PETUGAS --}}
                    @if(Auth::user()->role == 'petugas')
                        <div class="text-xs uppercase text-gray-500 px-4 mt-6 mb-2">Menu Petugas</div>
                        <a href="{{ route('petugas.peminjaman.index') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-clipboard-check w-6 text-center mr-2"></i> Persetujuan Pinjam
                        </a>
                        <a href="{{ route('petugas.pengembalian.monitor') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-desktop w-6 text-center mr-2"></i> Pantau Kembali
                        </a>
                        <a href="{{ route('petugas.laporan') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-file-pdf w-6 text-center mr-2"></i> Cetak Laporan
                        </a>
                    @endif

                    {{-- MENU KHUSUS PEMINJAM --}}
                    @if(Auth::user()->role == 'peminjam')
                        <div class="text-xs uppercase text-gray-500 px-4 mt-6 mb-2">Menu Peminjam</div>
                        <a href="{{ route('peminjam.alat.index') }}" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-search w-6 text-center mr-2"></i> Cari Alat
                        </a>
                        <a href="#" class="flex items-center py-2.5 px-4 rounded-lg hover:bg-slate-800 transition">
                            <i class="fas fa-book-reader w-6 text-center mr-2"></i> Pinjaman Saya
                        </a>
                    @endif
                </nav>
            </div>

            <div class="flex-1 flex flex-col">
                @include('layouts.navigation')

                @if (isset($header))
                    <header class="bg-white shadow-sm border-b no-print">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="flex-1 p-6 overflow-y-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        <style>
            @media print {
                .no-print { display: none !important; }
                .w-64 { display: none !important; }
            }
        </style>
    </body>
</html>