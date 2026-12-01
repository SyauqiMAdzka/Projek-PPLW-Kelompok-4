<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
 public function up(): void
{
    Schema::create('detail_peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('peminjaman_id')->constrained('peminjaman');
        $table->foreignId('barang_id')->constrained('barang');
        $table->integer('jumlah');
        $table->unique(['peminjaman_id', 'barang_id']);
    });

    DB::statement("
        ALTER TABLE detail_peminjaman
        ADD CONSTRAINT chk_jumlah_peminjaman
        CHECK (jumlah > 0)
    ");
}

public function down(): void
{
    Schema::dropIfExists('detail_peminjaman');
}
};
