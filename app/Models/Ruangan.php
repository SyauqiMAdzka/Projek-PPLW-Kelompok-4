<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    public $timestamps = false;

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'lokasi',
        'kapasitas',
        'fasilitas',
        'status'
    ];

    public function reservasiRuangan()
    {
        return $this->hasMany(ReservasiRuangan::class, 'ruangan_id');
    }
}
