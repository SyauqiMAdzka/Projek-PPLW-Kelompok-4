<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // ROLE
        DB::table('roles')->updateOrInsert(
            ['nama_role' => 'Admin'],
            ['nama_role' => 'Admin']
        );

        DB::table('roles')->updateOrInsert(
            ['nama_role' => 'Staff'],
            ['nama_role' => 'Staff']
        );

        DB::table('roles')->updateOrInsert(
            ['nama_role' => 'Guest'],
            ['nama_role' => 'Guest']
        );

        $adminRole = DB::table('roles')
            ->where('nama_role', 'Admin')
            ->first();

        $staffRole = DB::table('roles')
            ->where('nama_role', 'Staff')
            ->first();

        // USER
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@kantor.com'],
            [
                'role_id' => $adminRole->id,
                'nama' => 'Admin Utama',
                'password' => Hash::make('Admin123!'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'staff@kantor.com'],
            [
                'role_id' => $staffRole->id,
                'nama' => 'Staff Pertama',
                'password' => Hash::make('Staff123!'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // KATEGORI BARANG
        DB::table('kategori_barang')->updateOrInsert(
            ['nama_kategori' => 'Elektronik'],
            ['deskripsi' => 'Barang elektronik kantor']
        );

        DB::table('kategori_barang')->updateOrInsert(
            ['nama_kategori' => 'Peralatan Kantor'],
            ['deskripsi' => 'Peralatan untuk kegiatan kantor']
        );

        DB::table('kategori_barang')->updateOrInsert(
            ['nama_kategori' => 'Perlengkapan Rapat'],
            ['deskripsi' => 'Perlengkapan untuk kegiatan rapat']
        );

        // AMBIL ID KATEGORI
        $elektronik = DB::table('kategori_barang')
            ->where('nama_kategori', 'Elektronik')
            ->first();

        $peralatan = DB::table('kategori_barang')
            ->where('nama_kategori', 'Peralatan Kantor')
            ->first();

        $rapat = DB::table('kategori_barang')
            ->where('nama_kategori', 'Perlengkapan Rapat')
            ->first();

        // BARANG
        DB::table('barang')->updateOrInsert(
            ['kode_barang' => 'BRG001'],
            [
                'kategori_id' => $elektronik->id,
                'nama_barang' => 'Laptop Lenovo',
                'stok_total' => 10,
                'stok_tersedia' => 10,
                'kondisi' => 'Baik',
            ]
        );

        DB::table('barang')->updateOrInsert(
            ['kode_barang' => 'BRG002'],
            [
                'kategori_id' => $elektronik->id,
                'nama_barang' => 'Proyektor Epson',
                'stok_total' => 5,
                'stok_tersedia' => 5,
                'kondisi' => 'Baik',
            ]
        );

        DB::table('barang')->updateOrInsert(
            ['kode_barang' => 'BRG003'],
            [
                'kategori_id' => $elektronik->id,
                'nama_barang' => 'Printer Epson',
                'stok_total' => 3,
                'stok_tersedia' => 3,
                'kondisi' => 'Baik',
            ]
        );

        DB::table('barang')->updateOrInsert(
            ['kode_barang' => 'BRG004'],
            [
                'kategori_id' => $peralatan->id,
                'nama_barang' => 'Kursi Kantor',
                'stok_total' => 20,
                'stok_tersedia' => 20,
                'kondisi' => 'Baik',
            ]
        );

        DB::table('barang')->updateOrInsert(
            ['kode_barang' => 'BRG005'],
            [
                'kategori_id' => $rapat->id,
                'nama_barang' => 'Kabel HDMI',
                'stok_total' => 15,
                'stok_tersedia' => 15,
                'kondisi' => 'Baik',
            ]
        );

        // RUANGAN
        DB::table('ruangan')->updateOrInsert(
            ['kode_ruangan' => 'R001'],
            [
                'nama_ruangan' => 'Ruang Rapat A',
                'lokasi' => 'Lantai 1',
                'kapasitas' => 20,
                'fasilitas' => 'Proyektor, AC, Whiteboard',
                'status' => 'Aktif',
            ]
        );

        DB::table('ruangan')->updateOrInsert(
            ['kode_ruangan' => 'R002'],
            [
                'nama_ruangan' => 'Ruang Rapat B',
                'lokasi' => 'Lantai 2',
                'kapasitas' => 15,
                'fasilitas' => 'AC, Whiteboard, Meja Rapat',
                'status' => 'Aktif',
            ]
        );

        DB::table('ruangan')->updateOrInsert(
            ['kode_ruangan' => 'R003'],
            [
                'nama_ruangan' => 'Ruang Seminar',
                'lokasi' => 'Lantai 3',
                'kapasitas' => 50,
                'fasilitas' => 'Proyektor, Sound System, AC',
                'status' => 'Aktif',
            ]
        );
    }
}
