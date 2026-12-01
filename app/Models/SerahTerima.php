<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerahTerima extends Model
{
    protected $table = 'serah_terima';

    public $timestamps = false;

    protected $fillable = [
        'peminjaman_id',
        'admin_id',
        'tanggal_serah',
        'catatan'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function detailSerahTerima()
    {
        return $this->hasMany(DetailSerahTerima::class, 'serah_terima_id');
    }
}
