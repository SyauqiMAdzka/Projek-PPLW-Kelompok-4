<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users');
        $table->timestamp('tanggal_pengajuan')->useCurrent();
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->text('keperluan');
        $table->string('status', 20)->default('Menunggu');
    });

    DB::statement("
        ALTER TABLE peminjaman
        ADD CONSTRAINT chk_tanggal_peminjaman
        CHECK (tanggal_kembali >= tanggal_pinjam)
    ");

    DB::statement("
        ALTER TABLE peminjaman
        ADD CONSTRAINT chk_status_peminjaman
        CHECK (status IN ('Menunggu', 'Disetujui', 'Ditolak', 'Diproses', 'Selesai'))
    ");
}

public function down(): void
{
    Schema::dropIfExists('peminjaman');
}
};
