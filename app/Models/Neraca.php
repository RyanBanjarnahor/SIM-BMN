<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Neraca extends Model
{
    use HasFactory;

    // Izin simpan kolom-kolom ini
    protected $fillable = [
        'kode_satker', 'tahun', 'total_nilai_neraca', 'total_penyusutan',
        'persediaan', 'tanah', 'peralatan_mesin', 'gedung_bangunan',
        'jalan_irigasi', 'aset_tetap_renovasi', 'aset_tetap_lainnya',
        'kdp', 'aset_tak_berwujud'
    ];
}

