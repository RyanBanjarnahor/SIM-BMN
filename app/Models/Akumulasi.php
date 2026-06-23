<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Akumulasi extends Model
{
    use HasFactory;
    protected $fillable = ['satker', 'nilai'];
}

