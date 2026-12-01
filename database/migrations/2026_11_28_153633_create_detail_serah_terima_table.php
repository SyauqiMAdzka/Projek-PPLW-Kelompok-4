<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
public function up(): void
{
    Schema::create('detail_serah_terima', function (Blueprint $table) {
        $table->id();
        $table->foreignId('serah_terima_id')->constrained('serah_terima');
        $table->foreignId('detail_peminjaman_id')->constrained('detail_peminjaman');
        $table->integer('jumlah_diserahkan');
    });

    DB::statement("
        ALTER TABLE detail_serah_terima
        ADD CONSTRAINT chk_jumlah_diserahkan
        CHECK (jumlah_diserahkan > 0)
    ");
}

public function down(): void
{
    Schema::dropIfExists('detail_serah_terima');
}
};
