<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    // Tambahkan kolom-kolom ini sesuai dengan migration yang Anda buat tadi
    protected $fillable = [
        'wilayah',
        'tipe_layanan',
        'waktu_mulai',
        'waktu_selesai',
        'penyebab',
        'kendala_lapangan',
        'durasi_menit'
    ];
}