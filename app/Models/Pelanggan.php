<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // Memberitahu Eloquent untuk menggunakan tabel 'pelanggan'
    protected $table = 'pelanggan';

    protected $primaryKey = 'idpelanggan';

    protected $fillable = [
        'namapelanggan',
        'jeniskelamin',
        'notelp',
        'alamat',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'idpelanggan', 'idpelanggan');
    }
}