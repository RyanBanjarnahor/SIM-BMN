<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NeracaBmn extends Model
{
    use HasFactory;

    // Mengunci nama tabel agar tidak salah baca
    protected $table = 'neraca_bmns';
    
    protected $guarded = ['id'];

    // Relasi ke tabel Satker
    public function satker()
    {
        return $this->belongsTo(Satker::class, 'satker_id');
    }
}

