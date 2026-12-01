<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('detail_pengembalian', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pengembalian_id')->constrained('pengembalian');
        $table->foreignId('detail_serah_terima_id')->constrained('detail_serah_terima');
        $table->integer('jumlah_dikembalikan');
        $table->string('kondisi_kembali', 30);
    });

    DB::statement("
        ALTER TABLE detail_pengembalian
        ADD CONSTRAINT chk_jumlah_dikembalikan
        CHECK (jumlah_dikembalikan > 0)
    ");

    DB::statement("
        ALTER TABLE detail_pengembalian
        ADD CONSTRAINT chk_kondisi_kembali
        CHECK (kondisi_kembali IN ('Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'))
    ");
}

public function down(): void
{
    Schema::dropIfExists('detail_pengembalian');
}
};
