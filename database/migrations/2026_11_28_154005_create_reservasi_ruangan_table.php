<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('reservasi_ruangan', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained('users');
        $table->foreignId('ruangan_id')->constrained('ruangan');

        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->time('jam_selesai');

        $table->text('keperluan');

        $table->string('status', 20)->default('Menunggu');

        $table->timestamp('created_at')->useCurrent();

        $table->index(
            ['ruangan_id', 'tanggal', 'status'],
            'idx_reservasi_jadwal'
        );
    });

    DB::statement("
        ALTER TABLE reservasi_ruangan
        ADD CONSTRAINT chk_jam_reservasi
        CHECK (jam_selesai > jam_mulai)
    ");

    DB::statement("
        ALTER TABLE reservasi_ruangan
        ADD CONSTRAINT chk_status_reservasi
        CHECK (status IN ('Menunggu', 'Disetujui', 'Ditolak', 'Selesai', 'Dibatalkan'))
    ");
}

public function down(): void
{
    Schema::dropIfExists('reservasi_ruangan');
}
};
