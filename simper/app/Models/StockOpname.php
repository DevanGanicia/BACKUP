<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $table = 'stock_opname';
    protected $primaryKey = 'id_stock_opname';

    protected $fillable = [
        'id_buku',
        'tanggal_opname',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'keterangan',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }
}