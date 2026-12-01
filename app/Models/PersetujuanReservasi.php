<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersetujuanReservasi extends Model
{
    protected $table = 'persetujuan_reservasi';

    public $timestamps = false;

    protected $fillable = [
        'reservasi_id',
        'admin_id',
        'keputusan',
        'catatan',
        'diproses_at'
    ];

    public function reservasiRuangan()
    {
        return $this->belongsTo(ReservasiRuangan::class, 'reservasi_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
