<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menggunakan nama tabel 'user'
        Schema::create('user', function (Blueprint $table) {
            $table->id('iduser');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('namuser');
            $table->enum('privilege', ['administrator', 'waiter', 'kasir', 'owner'])->default('waiter');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};