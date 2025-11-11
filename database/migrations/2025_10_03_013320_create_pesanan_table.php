<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('idpesanan');
            
            // Foreign key yang hilang dan menyebabkan error
            $table->foreignId('iduser')->constrained('users', 'id');
            $table->foreignId('idpelanggan')->constrained('pelanggan', 'idpelanggan');

            // Foreign key yang sudah ada
            $table->foreignId('idtransaksi')->constrained('transaksi', 'idtransaksi')->onDelete('cascade');
            $table->foreignId('idmenu')->constrained('menu', 'idmenu')->onDelete('cascade');
            
            // Kolom detail
            $table->integer('jumlah');
            $table->integer('harga_saat_pesan');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};