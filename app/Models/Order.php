<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'nama_lengkap',
        'nomor_whatsapp',
        'jenis_sepatu',
        'paket_layanan',
        'catatan_tambahan',
    ];
}
