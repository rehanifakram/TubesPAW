<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'motor_id',
        'user_id',
        'tanggal_booking',
        'tanggal_masuk',
        'keluhan',
        'biaya_bubutan',
        'total_biaya',
        'status',
        'catatan_progres',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'datetime',
            'tanggal_masuk' => 'datetime',
        ];
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailLayanans()
    {
        return $this->hasMany(DetailTransaksiLayanan::class);
    }

    public function detailSpareparts()
    {
        return $this->hasMany(DetailTransaksiSparepart::class);
    }
}
