<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'tanggal_pengajuan',
        'tanggal_pinjam',
        'tanggal_kembali',
        'keperluan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id');
    }

    public function persetujuanPeminjaman()
    {
        return $this->hasMany(PersetujuanPeminjaman::class, 'peminjaman_id');
    }

    public function serahTerima()
    {
        return $this->hasMany(SerahTerima::class, 'peminjaman_id');
    }

    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'peminjaman_id');
    }
}
