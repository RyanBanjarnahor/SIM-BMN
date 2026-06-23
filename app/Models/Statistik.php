<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statistik extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun',
        'nilai_neraca',
        'nilai_penyusutan',
        'persediaan',
        'tanah',
        'peralatan_mesin',
        'gedung_bangunan',
        'jalan_irigasi_jaringan',
        'aset_tetap_renovasi',
        'aset_tetap_lainnya',
        'kdp',
        'aset_tak_berwujud',
    ];
}
