<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pelanggan',
        'nama_pelanggan',
        'jenis_pelanggan',
        'plafon_piutang',
        'tempo_hari',
        'alamat',
        'telepon',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
