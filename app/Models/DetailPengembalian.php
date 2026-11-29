<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengembalian extends Model
{
    protected $table = 'detail_pengembalian';

    public $timestamps = false;

    protected $fillable = [
        'pengembalian_id',
        'detail_serah_terima_id',
        'jumlah_dikembalikan',
        'kondisi_kembali'
    ];

    public function pengembalian()
    {
        return $this->belongsTo(Pengembalian::class, 'pengembalian_id');
    }

    public function detailSerahTerima()
    {
        return $this->belongsTo(DetailSerahTerima::class, 'detail_serah_terima_id');
    }
}
