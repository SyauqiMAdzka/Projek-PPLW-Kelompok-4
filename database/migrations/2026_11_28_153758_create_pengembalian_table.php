<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('pengembalian', function (Blueprint $table) {
        $table->id();

        $table->foreignId('peminjaman_id')
              ->constrained('peminjaman');

        $table->foreignId('admin_id')
              ->constrained('users');

        $table->timestamp('tanggal_pengembalian')
              ->useCurrent();

        $table->text('catatan')->nullable();
    });
}

public function down(): void
{
    Schema::dropIfExists('pengembalian');
}
};
