<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    /**
     * Beritahu Laravel untuk menggunakan tabel 'meja' (tunggal).
     * @var string
     */
    protected $table = 'meja';

    /**
     * Beritahu Laravel nama primary key Anda adalah 'idmeja' (agar konsisten).
     * @var string
     */
    protected $primaryKey = 'idmeja';

    /**
     * Kolom yang boleh diisi secara massal.
     * @var array
     */
    protected $fillable = [
        'nomor_meja',
        'status',
    ];
}