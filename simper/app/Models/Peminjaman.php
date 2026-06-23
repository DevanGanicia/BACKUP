<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_siswa',
        'id_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status_peminjaman',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}