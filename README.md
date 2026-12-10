# OffseT — Office Asset Tracker

Aplikasi web Laravel untuk mengelola inventaris kantor, pengajuan dan persetujuan
peminjaman barang, serah-terima dan pengembalian barang, serta reservasi ruangan.
Aplikasi menggunakan PostgreSQL dan menyediakan akses Guest baca-saja, Admin,
dan Staff.

## Anggota dan pembagian tanggung jawab

| Nama | NIM | Peran dan bagian utama |
|---|---|---|
| Syauqi Muhammad Adzka | 434251076 | Anggota 1: repository/branch, autentikasi dan RBAC, seeder akun, M1 Barang, T1 Pengajuan, T2 Persetujuan |
| Rasya Ishak Mahendi | 434251083 | Anggota 2: layout Blade, Guest dan dashboard, M2 Kategori Barang, T3 Serah-terima, T4 Pengembalian |
| Muhammad Faris Faisal | 434151089 | Anggota 3: pengujian otomatis, laporan Query Builder, README dan ERD, M3 Ruangan, T5 Reservasi Ruangan, Docker opsional |

Pembagian ini mengikuti format tanggung jawab kelompok tiga anggota pada lembar
tugas. Bantuan melalui Pull Request dan code review tetap dapat dilakukan anggota
lain.

## Role dan matriks hak akses

- **Guest:** pengunjung tanpa login; hanya dapat melihat katalog barang dan
  ruangan aktif serta membuka login/registrasi.
- **Role 1 — Admin:** mengelola master dan memproses peminjaman, serah-terima,
  pengembalian, serta persetujuan reservasi.
- **Role 2 — Staff:** membaca katalog, mengajukan peminjaman dan reservasi, serta
  melihat transaksi miliknya sendiri.

| Fitur | Guest | Role 2 — Staff | Role 1 — Admin |
|---|---|---|---|
| M1 Barang | R | R | C/R/U/D |
| M2 Kategori Barang | R melalui katalog | R melalui katalog | C/R/U/D |
| M3 Ruangan | R ruangan aktif | R ruangan aktif | C/R/U/D |
| T1 Pengajuan peminjaman | - | C, R miliknya | R semua |
| T2 Persetujuan peminjaman | - | R miliknya | R/U semua |
| T3 Serah-terima barang | - | R miliknya | C/R semua |
| T4 Pengembalian barang | - | R miliknya | C/R semua |
| T5 Reservasi ruangan | - | C, R miliknya | R/U semua |
| Laporan inventaris/peminjaman | - | - | R |

Route menggunakan middleware di sisi server; menyembunyikan menu bukan mekanisme
otorisasi. T3 dan T4 adalah catatan kejadian bertahap pada peminjaman; kemajuan
status keseluruhannya tercermin pada status header peminjaman.

## Data master dan transaksi

### Data master

1. **M1 Barang** — kode, nama, kategori, stok total/tersedia, dan kondisi.
2. **M2 Kategori Barang** — klasifikasi barang; satu kategori dapat memiliki
   banyak barang.
3. **M3 Ruangan** — kode, nama, lokasi, kapasitas, fasilitas, dan status aktif.

### Lima proses transaksi

1. **T1 Pengajuan peminjaman:** Staff mengirim satu header dengan beberapa
   detail barang dan jadwal per detail. Penyimpanan dilakukan secara atomik.
2. **T2 Persetujuan peminjaman:** Admin menyetujui atau menolak pengajuan yang
   masih Menunggu. Jika stok belum mencukupi, persetujuan perlu catatan
   konfirmasi.
3. **T3 Serah-terima:** Admin dapat menyerahkan barang secara bertahap. Stok
   tersedia berkurang sesuai jumlah yang diserahkan.
4. **T4 Pengembalian:** Admin dapat mencatat pengembalian bertahap dan beberapa
   kondisi dalam satu pengiriman. Hanya barang berkondisi Baik yang menambah
   stok tersedia kembali.
5. **T5 Reservasi ruangan:** Staff mengajukan ruangan dan rentang waktu; jadwal
   bentrok ditolak dan Admin memberikan keputusan. Jam reservasi dibatasi
   pukul 08.00–17.00; pengajuan Menunggu dan Disetujui sama-sama menahan slot.

### Kemudahan akses

- QR pada dashboard Staff membuka formulir peminjaman. QR hanya berisi tautan
  ke route Staff yang dilindungi middleware; pemohon harus login. Nama dan email
  peminjam ditampilkan dari sesi akun aktif dan tidak dapat diubah dari form.
- QR menggunakan URL lengkap dari aplikasi. Untuk pemindaian HP setelah deploy,
  atur `APP_URL` ke alamat domain HTTPS yang bisa diakses publik/dari jaringan
  perangkat. Buat ulang cache konfigurasi sesudah mengubah environment. QR tidak
  dapat membuka aplikasi yang hanya berjalan pada `localhost` komputer lain.
- Kalender publik tersedia di `/ketersediaan-ruangan` untuk Guest, Staff, dan
  Admin. Kalender menampilkan rentang waktu kosong/terpakai untuk ruangan aktif
  sampai 90 hari ke depan tanpa nama pemesan atau keperluannya.
- Form login dan registrasi menggunakan layout responsif yang sejalan dengan
  tema inventaris. Halaman tes/OTP/preview developer tidak dipublikasikan sebagai
  route aplikasi.
- Histori peminjaman menampilkan pelaku dan waktu kejadian; rincian barang
  merangkum jumlah diminta, diserahkan, dikembalikan, dan status prosesnya.
- Dashboard Admin menghitung ringkasan barang/stok, peminjaman dan reservasi
  menunggu, status transaksi, kondisi barang, serta menampilkan lima aktivitas
  terbaru dari database saat halaman dibuka.

## Peta requirement ke kode

| Requirement | Lokasi | Fungsi |
|---|---|---|
| Routing aplikasi, route Guest publik, dan route ber-role | `routes/web.php` | Mengarahkan request, menyediakan katalog baca-saja, resource route master, serta route transaksi yang dibatasi role. |
| Autentikasi, registrasi Guest, hash password | `app/Http/Controllers/AuthController.php` | Login/logout, validasi registrasi, menetapkan role Guest dari server, dan menyimpan password ter-hash. |
| RBAC | `app/Http/Middleware/RoleMiddleware.php`, `bootstrap/app.php` | Memeriksa role dari relasi database dan mendaftarkan alias middleware `role`; akses yang dilarang menghasilkan 403. |
| Role dan user | `database/migrations/2026_11_28_152914_create_roles_table.php`, `database/migrations/2026_11_28_152945_create_users_table.php`, `app/Models/Role.php`, `app/Models/User.php` | Menyimpan role pada basis data, FK user ke role, dan relasi Eloquent. |
| M1 Barang | `database/migrations/2026_11_28_153116_create_barang_table.php`, `app/Models/Barang.php`, `app/Http/Controllers/BarangController.php`, `resources/views/admin/barang/` | Skema, relasi kategori, CRUD, validasi, pencarian, pagination, dan perlindungan stok/riwayat. |
| M2 Kategori Barang | `database/migrations/2026_11_28_153026_create_kategori_barang_table.php`, `app/Models/KategoriBarang.php`, `app/Http/Controllers/KategoriBarangController.php`, `resources/views/admin/kategori/` | CRUD, validasi, pencarian, pagination, dan pencegahan hapus kategori yang masih dipakai barang. |
| M3 Ruangan | `database/migrations/2026_11_28_153152_create_ruangan_table.php`, `app/Models/Ruangan.php`, `app/Http/Controllers/RuanganController.php`, `resources/views/admin/ruangan/` | CRUD, validasi, pencarian, pagination, dan perlindungan riwayat reservasi. |
| T1/T2/T3/T4 peminjaman | `app/Http/Controllers/PeminjamanController.php`, `database/migrations/2026_11_28_153259_create_peminjaman_table.php`, `database/migrations/2026_11_30_000001_add_schedule_to_detail_peminjaman_table.php` | Mengelola header-detail, status, jadwal tiap barang, keputusan, serah-terima, pengembalian, stok, dan histori. |
| QR peminjaman Staff | `resources/views/staff/dashboard.blade.php`, `resources/js/app.js`, `app/Http/Controllers/PeminjamanController.php` | QR menuju form yang hanya dapat dibuka Staff login; identitas peminjam berasal dari sesi, tidak dibawa dalam QR. |
| Kalender ketersediaan ruangan | `app/Http/Controllers/ReservasiRuanganController.php`, `resources/views/reservasi/ketersediaan.blade.php`, `routes/web.php` | Menampilkan tanggal dan rentang kosong/terpakai pada 08.00–17.00 untuk 90 hari ke depan tanpa membocorkan pemesan. |
| T5 reservasi ruangan | `app/Http/Controllers/ReservasiRuanganController.php`, `database/migrations/2026_11_28_154005_create_reservasi_ruangan_table.php`, `database/migrations/2026_11_28_154108_create_persetujuan_reservasi_table.php` | Menyimpan pemohon dan waktu, membatasi jam operasional, mencegah bentrok jadwal, serta mencatat keputusan Admin. |
| Laporan Query Builder | `app/Http/Controllers/LaporanController.php`, `resources/views/admin/laporan/inventaris.blade.php` | Menggabungkan barang, kategori, detail, dan header peminjaman; menghitung jumlah peminjaman dan unit yang diminta. |
| Seeder dan data demo | `database/seeders/DatabaseSeeder.php`, `database/seeders/InitialDataSeeder.php` | Menyiapkan role, akun Admin/Staff, kategori, barang, dan ruangan awal. |
| Primary key, foreign key, relasi Eloquent, dan `$fillable` | `database/migrations/`, `app/Models/` | Migration membentuk struktur relasional; model menyediakan relasi dan membatasi mass assignment. |
| Validasi server-side dan transaksi atomik | `app/Http/Controllers/BarangController.php`, `app/Http/Controllers/KategoriBarangController.php`, `app/Http/Controllers/RuanganController.php`, `app/Http/Controllers/PeminjamanController.php`, `app/Http/Controllers/ReservasiRuanganController.php` | Memvalidasi request; proses peminjaman dan reservasi menggunakan transaksi database sesuai kebutuhan. |
| CSRF pada form | `resources/views/auth/`, `resources/views/admin/`, `resources/views/staff/` | Form yang mengubah data memakai token `@csrf`; validasi tetap dilakukan di controller. |
| Pengujian otomatis | `tests/Feature/PeminjamanSubmissionTest.php`, `tests/Feature/ProjectRequirementsTest.php` | Memeriksa alur T1-T5, RBAC, Guest, pencarian/pagination, laporan, dan validasi utama. |
| Layout dan dashboard role | `resources/views/layout.blade.php`, `resources/views/layouts/app.blade.php`, `resources/views/layouts/guest.blade.php`, `resources/views/auth/`, `resources/views/admin/dashboard.blade.php`, `resources/views/staff/dashboard.blade.php`, `resources/views/guest/` | `layout` adalah shell HTML bersama; halaman autentikasi memakai layout responsif; `layouts.app` kompatibilitas untuk view lama dan mewarisi shell utama. |
| ERD dan dokumentasi | Bagian ERD pada README ini | Menampilkan tabel, PK, FK, dan relasi utama aplikasi. |

## ERD

Diagram berikut menggambarkan 14 tabel aplikasi, primary key (`PK`), foreign key
(`FK`), dan relasi utama.

```mermaid
erDiagram
    roles {
        bigint id PK
        string nama_role
    }
    users {
        bigint id PK
        bigint role_id FK
        string nama
        string email
    }
    kategori_barang {
        bigint id PK
        string nama_kategori
    }
    barang {
        bigint id PK
        bigint kategori_id FK
        string kode_barang
        integer stok_total
        integer stok_tersedia
    }
    ruangan {
        bigint id PK
        string kode_ruangan
        string status
    }
    peminjaman {
        bigint id PK
        bigint user_id FK
        timestamp tanggal_pengajuan
        string status
    }
    detail_peminjaman {
        bigint id PK
        bigint peminjaman_id FK
        bigint barang_id FK
        date tanggal_pinjam
        date tanggal_kembali
        integer jumlah
    }
    persetujuan_peminjaman {
        bigint id PK
        bigint peminjaman_id FK
        bigint admin_id FK
        string keputusan
    }
    serah_terima {
        bigint id PK
        bigint peminjaman_id FK
        bigint admin_id FK
        timestamp tanggal_serah
    }
    detail_serah_terima {
        bigint id PK
        bigint serah_terima_id FK
        bigint detail_peminjaman_id FK
        integer jumlah_diserahkan
    }
    pengembalian {
        bigint id PK
        bigint peminjaman_id FK
        bigint admin_id FK
        timestamp tanggal_pengembalian
    }
    detail_pengembalian {
        bigint id PK
        bigint pengembalian_id FK
        bigint detail_serah_terima_id FK
        string kondisi_kembali
        integer jumlah_dikembalikan
    }
    reservasi_ruangan {
        bigint id PK
        bigint user_id FK
        bigint ruangan_id FK
        date tanggal
        string status
    }
    persetujuan_reservasi {
        bigint id PK
        bigint reservasi_id FK
        bigint admin_id FK
        string keputusan
    }

    roles ||--o{ users : memiliki
    kategori_barang ||--o{ barang : mengelompokkan
    users ||--o{ peminjaman : mengajukan
    peminjaman ||--|{ detail_peminjaman : berisi
    barang ||--o{ detail_peminjaman : diminta
    peminjaman ||--o{ persetujuan_peminjaman : diputuskan
    users ||--o{ persetujuan_peminjaman : admin
    peminjaman ||--o{ serah_terima : diserahkan
    users ||--o{ serah_terima : admin
    serah_terima ||--|{ detail_serah_terima : memiliki
    detail_peminjaman ||--o{ detail_serah_terima : dipenuhi
    peminjaman ||--o{ pengembalian : dikembalikan
    users ||--o{ pengembalian : admin
    pengembalian ||--|{ detail_pengembalian : memiliki
    detail_serah_terima ||--o{ detail_pengembalian : diperiksa
    users ||--o{ reservasi_ruangan : mengajukan
    ruangan ||--o{ reservasi_ruangan : dipesan
    reservasi_ruangan ||--o{ persetujuan_reservasi : diputuskan
    users ||--o{ persetujuan_reservasi : admin
```

## Instalasi dan menjalankan aplikasi

### Prasyarat

- PHP sesuai `composer.json`, Composer, Node.js/npm.
- PostgreSQL aktif.
- Database PostgreSQL **kosong khusus untuk instalasi baru**.

### Langkah di PowerShell

1. Buat database kosong melalui pgAdmin atau PostgreSQL:

   ```sql
   CREATE DATABASE inventaris_db;
   ```

2. Dari folder proyek, salin konfigurasi contoh dan sesuaikan koneksi lokal:

   ```powershell
   Copy-Item .env.example .env
   ```

   Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan
   `DB_PASSWORD` di `.env`.

3. Pasang dependency, buat application key, lalu jalankan migration dan seeder:

   ```powershell
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Pasang dependency frontend, build asset, dan jalankan aplikasi:

   ```powershell
   npm install
   npm run build
   php artisan serve
   ```

5. Buka URL yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

**Peringatan database:** jangan menjalankan `migrate:fresh` pada database yang
berisi data yang ingin dipertahankan. Database lama proyek pernah memiliki tabel
`roles` tanpa riwayat migration yang cocok; untuk database tersebut, backup dan
rekonsiliasi riwayat/skema harus dilakukan terlebih dahulu. Panduan di atas
ditujukan untuk database kosong. Migration PostgreSQL perlu dikonfirmasi berhasil
pada lingkungan kelompok sebelum demo akhir.

## Akun seeder

`php artisan migrate --seed` membuat akun lokal berikut. Password demo berasal
dari `InitialDataSeeder`; ganti sebelum aplikasi digunakan di luar demonstrasi.

| Email | Role | Password demo |
|---|---|---|
| `admin@kantor.com` | Admin | `Admin123!` |
| `staff@kantor.com` | Staff | `Staff123!` |

Role Guest tersedia untuk registrasi mandiri dan selalu diberikan oleh server;
pengunjung juga dapat melihat katalog tanpa mendaftar.

## Pengujian dan skenario demo

Jalankan pengujian otomatis:

```powershell
php artisan test
```

Suite menggunakan SQLite in-memory untuk menguji aturan aplikasi dan belum
memvalidasi migration pada PostgreSQL. Jalankan ulang `php artisan test`,
`php artisan view:cache`, dan `npm run build` setelah melakukan perubahan.

Alur demo yang disarankan:

1. Buka `/guest/dashboard` tanpa login; lihat barang, ruangan, dan kalender
   ketersediaan. Pastikan jadwal kalender tidak menampilkan identitas pemesan.
2. Login sebagai Staff; pindai QR pada dashboard (atau buka formulir langsung),
   periksa identitas terisi dari akun, lalu ajukan beberapa barang/jadwal.
3. Login sebagai Admin; setujui atau tolak pengajuan dan perlihatkan catatan.
4. Lakukan serah-terima sebagian; tunjukkan stok berkurang.
5. Kembalikan barang dengan lebih dari satu kondisi; tunjukkan stok hanya
   bertambah untuk kondisi Baik, status jumlah per barang, dan histori pelaku/waktu.
6. Sebagai Staff, pilih rentang waktu kosong dari kalender lalu ajukan reservasi.
   Coba jadwal bentrok atau di luar pukul 08.00–17.00; pengajuan harus ditolak.
   Sebagai Admin, putuskan reservasi.
7. Buka laporan inventaris untuk melihat agregasi peminjaman per barang.
8. Uji akses langsung ke route Admin menggunakan akun Staff; server harus
   mengembalikan 403.

Tes otomatis saat ini menggunakan SQLite in-memory untuk menguji aturan aplikasi;
tes tersebut bukan pengganti menjalankan migration dan skenario akhir pada
PostgreSQL.

## Konfirmasi sebelum penilaian

- Pendaftaran tema kepada dosen dan keunikan tema harus dikonfirmasi kelompok;
  status tersebut tidak dapat dibuktikan dari repository.
- Riwayat Pull Request/code review GitHub dan kontribusi tiap anggota perlu
  dipastikan dari repository GitHub.
- Kesiapan presentasi serta pemahaman individual harus dilatih dan dinilai
  langsung bersama anggota kelompok.
- Migration dan seeding pada database PostgreSQL kosong perlu diuji di
  lingkungan kelompok; jangan menyamakan tes SQLite dengan validasi PostgreSQL.

## Docker

Docker bersifat opsional sesuai ketentuan tugas dan belum menjadi bagian dari
instruksi setup utama ini.
