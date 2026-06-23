<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku'; // ← PENTING (bukan bukus)

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'isbn',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
    ];
}