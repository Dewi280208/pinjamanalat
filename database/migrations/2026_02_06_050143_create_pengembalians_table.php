<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pengembalian', function (Blueprint $table) {
        $table->id('id_pengembalian'); // Primary Key sesuai ERD
        $table->foreignId('id_peminjaman')->constrained('peminjaman', 'id_peminjaman');
        $table->foreignId('id_user')->constrained('users', 'id_user'); // Admin yang memproses
        $table->date('tanggal_dikembalikan');
        $table->integer('terlambat')->default(0);
        $table->decimal('denda', 10, 2)->default(0);
        $table->integer('jumlah_kembali');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // PERBAIKAN 2: Nama tabel harus sama dengan yang di up ('pengembalian')
        Schema::dropIfExists('pengembalian');
    }
};