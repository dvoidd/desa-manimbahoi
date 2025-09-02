<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infografis extends Model
{
    use HasFactory;

    // Nama tabel secara eksplisit
    protected $table = 'infografis';

    protected $fillable = [
        'nama',
        'gambar',
    ];
}
