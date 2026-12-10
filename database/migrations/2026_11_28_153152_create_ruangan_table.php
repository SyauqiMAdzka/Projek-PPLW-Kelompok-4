<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('ruangan', function (Blueprint $table) {
        $table->id();

        $table->string('kode_ruangan', 30)->unique();
        $table->string('nama_ruangan', 100);
        $table->string('lokasi', 150);

        $table->integer('kapasitas');
        $table->text('fasilitas')->nullable();

        $table->string('status', 20)->default('Aktif');
    });

    DB::statement("
        ALTER TABLE ruangan
        ADD CONSTRAINT chk_kapasitas
        CHECK (kapasitas > 0)
    ");

    DB::statement("
        ALTER TABLE ruangan
        ADD CONSTRAINT chk_status_ruangan
        CHECK (status IN ('Aktif', 'Tidak Aktif'))
    ");
}

public function down(): void
{
    Schema::dropIfExists('ruangan');
}
};
