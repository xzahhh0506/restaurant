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
        // Migrasi ini akan membuat tabel 'menu' lengkap dengan semua kolomnya
        Schema::create('menu', function (Blueprint $table) {
            $table->id('idmenu');
            $table->string('namamenu');
            $table->integer('harga');
            $table->string('kategori')->default('Lainnya');
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};