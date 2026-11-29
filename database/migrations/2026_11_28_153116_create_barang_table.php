<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('barang', function (Blueprint $table) {
        $table->id();

        $table->foreignId('kategori_id')
              ->constrained('kategori_barang');

        $table->string('kode_barang', 30)->unique();
        $table->string('nama_barang', 150);

        $table->integer('stok_total')->default(0);
        $table->integer('stok_tersedia')->default(0);

        $table->string('kondisi', 30)->default('Baik');
    });

    DB::statement("
        ALTER TABLE barang
        ADD CONSTRAINT chk_stok_total
        CHECK (stok_total >= 0)
    ");

    DB::statement("
        ALTER TABLE barang
        ADD CONSTRAINT chk_stok_tersedia
        CHECK (stok_tersedia >= 0 AND stok_tersedia <= stok_total)
    ");
}

public function down(): void
{
    Schema::dropIfExists('barang');
}
};
