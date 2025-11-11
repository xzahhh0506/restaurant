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
        Schema::table('pesanan', function (Blueprint $table) {
            // Ubah kolom 'idtransaksi' agar bisa bernilai NULL
            $table->unsignedBigInteger('idtransaksi')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Kembalikan ke state semula (tidak bisa NULL)
            $table->unsignedBigInteger('idtransaksi')->nullable(false)->change();
        });
    }
};