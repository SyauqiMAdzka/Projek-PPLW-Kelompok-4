<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservasiRuangan extends Model
{
    protected $table = 'reservasi_ruangan';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'ruangan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function persetujuanReservasi()
    {
        return $this->hasMany(PersetujuanReservasi::class, 'reservasi_id');
    }
}
