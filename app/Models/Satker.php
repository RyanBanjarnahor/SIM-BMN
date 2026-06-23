<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satker extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 
        'kode_unit', 
        'singkatan', 
        'lokasi', 
        'tugas_fungsi'
    ];
    public function neraca()
    {
        return $this->hasOne(Neraca::class, 'kode_satker', 'kode_unit')->latest('tahun');
    }
}

