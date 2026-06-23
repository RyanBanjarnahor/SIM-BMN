<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_laporan',
        'jenis_laporan',
        'tahun',
        'tanggal_laporan',
        'keterangan',
        'bukti_foto',
        'status',
    ];
}
