<?php

// app/Models/Wisata.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $table = 'wisata'; // Opsional, untuk menegaskan nama tabel

    protected $fillable = [
        'nama',
        'alamat',
        'deskripsi',
        'gambar',
        'bisa_pesan_tiket',
        'link_tiket',
    ];
}
