<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
 public function up(): void
{
    Schema::create('persetujuan_peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('peminjaman_id')->constrained('peminjaman');
        $table->foreignId('admin_id')->constrained('users');
        $table->string('keputusan', 20);
        $table->text('catatan')->nullable();
        $table->timestamp('diproses_at')->useCurrent();
    });

    DB::statement("
        ALTER TABLE persetujuan_peminjaman
        ADD CONSTRAINT chk_keputusan_peminjaman
        CHECK (keputusan IN ('Disetujui', 'Ditolak'))
    ");
}

public function down(): void
{
    Schema::dropIfExists('persetujuan_peminjaman');
}
};
