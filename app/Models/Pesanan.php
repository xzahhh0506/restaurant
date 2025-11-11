<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $primaryKey = 'idpesanan';

protected $fillable = [
        'idtransaksi',
        'idmenu',
        'iduser',           // <-- Pastikan ini ada
        'idpelanggan',      // <-- Pastikan ini ada
        'nomor_meja',       // <-- Pastikan ini ada
        'jumlah',
        'harga_saat_pesan', // <-- Pastikan ini ada
        'subtotal',         // <-- Pastikan ini ada
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'idtransaksi', 'idtransaksi');
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'idmenu', 'idmenu');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'iduser', 'id');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'idpelanggan', 'idpelanggan');
    }
}