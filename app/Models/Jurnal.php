<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_jurnal',
        'no_referensi',
        'tanggal_jurnal',
        'keterangan',
        'total_debit',
        'total_kredit',
        'status_posting',
        'user_id',
    ];

    protected $casts = [
        'tanggal_jurnal' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(DetailJurnal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'no_referensi', 'id_transaksi');
    }
}
