<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temuan extends Model
{
    use HasFactory;

    protected $table = 'temuans';
    protected $fillable = [
        'no_lhp',
        'judul',
        'uraian',
        'komponen', 
        'sumber',
        'nilai_indikasi',
        'penanggung_jawab',
        'status',
        'tgl_temuan',
    ];
}


