<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    protected $fillable = [
        'nama',
        'merk',
        'deskripsi',
        'harga',
        'prosesor',
        'ram',
        'penyimpanan',
        'gambar',
    ];
}
