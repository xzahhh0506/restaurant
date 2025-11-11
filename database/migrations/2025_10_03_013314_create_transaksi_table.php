<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('idtransaksi');
            
            // Kolom ini benar: siapa kasir yang melayani
            // Pastikan Anda punya tabel 'user' dengan primary key 'iduser'
            // Jika tabel user Anda dari Laravel, primary key-nya adalah 'id'
            $table->foreignId('iduser')->constrained('users', 'id');
            
            // Kolom ini benar: siapa pelanggannya (bisa jadi tidak ada)
            $table->foreignId('idpelanggan')->nullable()->constrained('pelanggan', 'idpelanggan')->onDelete('set null');
            
            // Kolom ini untuk informasi pembayaran keseluruhan
            $table->integer('total_harga');
            $table->integer('total_bayar');
            $table->integer('kembalian');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};