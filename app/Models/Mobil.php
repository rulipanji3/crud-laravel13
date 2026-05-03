<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mobil extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nama',
        'gambar',
        'deskripsi',
        'harga',
        'stok',
    ];
}
