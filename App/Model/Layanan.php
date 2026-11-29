<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'kategori',
        'harga',
        'deskripsi',
    ];

    public function detailTransaksiLayanans()
    {
        return $this->hasMany(DetailTransaksiLayanan::class);
    }
}
