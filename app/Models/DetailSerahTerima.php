<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSerahTerima extends Model
{
    protected $table = 'detail_serah_terima';

    public $timestamps = false;

    protected $fillable = [
        'serah_terima_id',
        'detail_peminjaman_id',
        'jumlah_diserahkan'
    ];

    public function serahTerima()
    {
        return $this->belongsTo(SerahTerima::class, 'serah_terima_id');
    }

    public function detailPeminjaman()
    {
        return $this->belongsTo(DetailPeminjaman::class, 'detail_peminjaman_id');
    }

    public function detailPengembalian()
    {
        return $this->hasMany(DetailPengembalian::class, 'detail_serah_terima_id');
    }
}
