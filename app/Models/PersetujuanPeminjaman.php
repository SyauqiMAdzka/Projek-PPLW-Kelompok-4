<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersetujuanPeminjaman extends Model
{
    protected $table = 'persetujuan_peminjaman';

    public $timestamps = false;

    protected $fillable = [
        'peminjaman_id',
        'admin_id',
        'keputusan',
        'catatan',
        'diproses_at'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
