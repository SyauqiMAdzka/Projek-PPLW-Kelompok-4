<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'stok_total',
        'stok_tersedia',
        'kondisi',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'barang_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'barang_id');
    }
}
