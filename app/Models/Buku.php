<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
     protected $table = 'buku';

     protected $fillable = [
        'judul',
        'penulis',
        'cover',
        'judul_halaman',
        'penerbit',
        'tahun_terbit',
        'sinopsis',
     ]

};
