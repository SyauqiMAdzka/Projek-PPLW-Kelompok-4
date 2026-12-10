<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->date('tanggal_pinjam')->nullable();
            $table->date('tanggal_kembali')->nullable();
        });

        DB::statement('
            UPDATE detail_peminjaman AS detail
            SET tanggal_pinjam = peminjaman.tanggal_pinjam,
                tanggal_kembali = peminjaman.tanggal_kembali
            FROM peminjaman
            WHERE detail.peminjaman_id = peminjaman.id
        ');

        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->date('tanggal_pinjam')->nullable(false)->change();
            $table->date('tanggal_kembali')->nullable(false)->change();
            $table->dropUnique(['peminjaman_id', 'barang_id']);
            $table->unique(
                ['peminjaman_id', 'barang_id', 'tanggal_pinjam', 'tanggal_kembali'],
                'uq_detail_peminjaman_jadwal_barang'
            );
        });

        DB::statement('
            ALTER TABLE detail_peminjaman
            ADD CONSTRAINT chk_detail_tanggal_peminjaman
            CHECK (tanggal_kembali >= tanggal_pinjam)
        ');
    }

    public function down(): void
    {
        $duplicateBarang = DB::table('detail_peminjaman')
            ->select('peminjaman_id', 'barang_id')
            ->groupBy('peminjaman_id', 'barang_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateBarang) {
            throw new RuntimeException(
                'Cannot roll back item schedules while a loan contains multiple schedule rows for the same item.'
            );
        }

        DB::statement('ALTER TABLE detail_peminjaman DROP CONSTRAINT chk_detail_tanggal_peminjaman');

        Schema::table('detail_peminjaman', function (Blueprint $table) {
            $table->dropUnique('uq_detail_peminjaman_jadwal_barang');
            $table->dropColumn(['tanggal_pinjam', 'tanggal_kembali']);
            $table->unique(['peminjaman_id', 'barang_id']);
        });
    }
};
