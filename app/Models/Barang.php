<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_barang',
        'kategori_id',
        'nama_barang',
        'spesifikasi',
        'satuan',
        'harga_jual',
        'stok',
        'stok_minimum',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getStatusStokAttribute()
    {
        if ($this->stok <= 20) {
            return 'Kritis';
        }
        if ($this->stok <= $this->stok_minimum * 2) {
            return 'Terbatas';
        }
        return 'Aman';
    }
}
