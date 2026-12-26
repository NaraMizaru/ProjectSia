<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_transaksi',
        'no_faktur',
        'tanggal_transaksi',
        'pelanggan_id',
        'user_id',
        'metode_pembayaran',
        'status_pembayaran',
        'catatan_pengiriman',
        'subtotal',
        'potongan_diskon',
        'ongkos_kirim',
        'total_pendapatan',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function jurnal()
    {
        return $this->hasOne(Jurnal::class, 'no_referensi', 'id_transaksi');
    }
}
