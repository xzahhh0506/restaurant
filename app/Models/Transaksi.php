<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- Tambahkan ini jika perlu
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- Tambahkan ini jika perlu

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'idtransaksi';

    protected $fillable = [
        'iduser',
        'idpelanggan',
        'total_harga',
        'total_bayar',
        'kembalian',
        'status',
    ];

    /**
     * Relasi: Satu Transaksi dimiliki oleh satu User (Kasir).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'iduser', 'id');
    }

    /**
     * Relasi: Satu Transaksi bisa dimiliki oleh satu Pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'idpelanggan', 'idpelanggan');
    }

    /**
     * PERBAIKAN DI SINI:
     * Relasi: Satu Transaksi memiliki BANYAK item Pesanan.
     */
    public function pesanan(): HasMany
    {
        // Parameter kedua adalah nama foreign key di tabel 'pesanan'
        return $this->hasMany(Pesanan::class, 'idtransaksi');
    }
}