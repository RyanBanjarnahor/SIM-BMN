<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'kode_barang', 
        'nama_barang', 
        'kategori_aset', 
        'nup', 
        'merk_type', 
        'tahun_perolehan', 
        'kondisi', 
        'foto',
        'nilai_perolehan', 
        'akumulasi_penyusutan', 
        'lokasi_penempatan'
    ];
}

