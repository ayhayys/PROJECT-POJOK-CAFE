# Pojok Cafe — Sistem Reservasi Meja & Pre-Order Makanan

## Daftar Isi

1. [Deskripsi Aplikasi](#1-deskripsi-aplikasi)
2. [Tujuan dan Alasan Pembuatan](#2-tujuan-dan-alasan-pembuatan)
3. [Fitur Aplikasi](#3-fitur-aplikasi)
4. [Tata Cara Menjalankan Aplikasi](#4-tata-cara-menjalankan-aplikasi)

---

## 1. Deskripsi Aplikasi

**Pojok Cafe** adalah aplikasi web untuk reservasi meja dan pemesanan makanan di muka (pre-order), dengan suasana berbuka puasa di bulan Ramadhan. Customer bisa melihat menu, memesan makanan untuk tanggal tertentu, memilih meja lewat denah, membayar lewat QRIS atau transfer, lalu memantau status pesanan dari rumah.

Aplikasi ini dipakai oleh tiga peran:

| Peran        | Halaman awal setelah login         | Tugas utama                                                                                           |
| ------------ | ---------------------------------- | ----------------------------------------------------------------------------------------------------- |
| **Customer** | Beranda (`/`)                      | Melihat menu, pre-order makanan, reservasi meja, membayar, dan melihat riwayat.                       |
| **Kasir**    | Pesanan Masuk (`/cashier/pesanan`) | Memproses pesanan, memverifikasi pembayaran, mengatur status reservasi, dan menandai menu yang habis. |
| **Owner**    | Manajemen Menu (`/owner/menu`)     | Mengelola menu dan kategori, mengatur pembayaran, serta melihat dan mengunduh laporan.                |

**Teknologi yang digunakan**

| Bagian    | Teknologi                                              |
| --------- | ------------------------------------------------------ |
| Backend   | PHP 8.2, Laravel 12                                    |
| Database  | MySQL (lewat Laragon atau XAMPP)                       |
| Tampilan  | Blade, Tailwind CSS 3, Alpine.js, di-build dengan Vite |
| Laporan   | dompdf (PDF) dan OpenSpout (Excel)                     |
| Pengujian | PHPUnit (feature test)                                 |

---

## 2. Tujuan dan Alasan Pembuatan

### Latar belakang

Saat Ramadhan, kafe biasanya sangat ramai menjelang waktu berbuka. Di Pojok Cafe muncul beberapa masalah:

- Pelanggan datang tanpa kepastian meja, lalu harus menunggu atau pulang karena kafe penuh.
- Reservasi lewat telepon atau chat dicatat manual, sehingga sering terjadi **meja ganda** (satu meja dipesan dua orang di jam yang sama).
- Makanan baru dipesan saat pelanggan datang. Dapur kewalahan tepat di jam berbuka dan pelanggan menunggu lama.
- Pembayaran transfer dicek satu per satu lewat chat, rawan terlewat dan sulit dicocokkan.
- Owner tidak punya rekap pendapatan dan reservasi yang rapi. Laporan disusun manual.

### Tujuan

1. **Memberi kepastian meja** kepada pelanggan lewat reservasi online yang otomatis menolak meja yang sudah dibooking atau kapasitas yang tidak cukup.
2. **Mengurangi antrean dapur** di jam berbuka dengan pre-order: makanan sudah dipesan dan dibayar sebelum hari kedatangan, sehingga dapur bisa menyiapkannya lebih awal.
3. **Mempermudah kasir** memproses pesanan dan memverifikasi pembayaran QRIS/transfer dalam satu halaman.
4. **Membantu owner** mengelola menu dan mengambil keputusan berdasarkan laporan pendapatan dan reservasi yang bisa diunduh dalam bentuk PDF dan Excel.
5. **Mengurangi pencatatan manual** dan kesalahan manusia dengan aturan yang dijalankan sistem, misalnya harga selalu diambil dari database dan status pesanan berubah otomatis.

---

## 3. Fitur Aplikasi

### 3.1 Fitur Umum

- **Hak akses per peran.** Setiap peran hanya bisa membuka halamannya sendiri. Peran lain yang mencoba masuk mendapat error **403**, dan tamu yang belum login diarahkan ke halaman login.
- **Zona waktu WIB.** Semua tanggal dan jam ditampilkan dalam WIB (Asia/Jakarta).
- **Tampilan responsif.** Bisa dipakai di laptop maupun HP. Di layar kecil, menu dibuka lewat tombol hamburger.
- **Dialog konfirmasi** bergaya Pojok Cafe untuk aksi penting (hapus, sold out, konfirmasi pembayaran), menggantikan pop-up bawaan browser.
- **Pesan sukses dan error** tampil di bagian atas halaman, dalam Bahasa Indonesia.

### 3.2 Fitur Customer

| Fitur                                             | Keterangan                                                                                                                                                                                                                                                                                                                              |
| ------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Akun**                                          | Daftar (`/register`) dengan nama, email, nomor HP, dan password. Login, lupa password, dan logout.                                                                                                                                                                                                                                      |
| **Beranda** (`/`)                                 | Bagian sambutan layar penuh dan showcase **Menu Populer** pilihan owner. Klik thumbnail untuk berganti menu, dengan dekorasi yang mengikuti jenis menu.                                                                                                                                                                                 |
| **Daftar Menu** (`/menu`)                         | Semua menu aktif dengan foto, kategori, deskripsi, dan harga. Ada pencarian nama dan filter kategori (Coffee, Non Coffee, Food, Snack). Menu yang habis hari ini ditandai **Sold Out**.                                                                                                                                                 |
| **Keranjang & Pre-Order**                         | Keranjang tersimpan di browser. Customer mengatur jumlah item, memilih **tanggal dihidangkan** (minimal hari ini), dan memilih pembayaran **Bayar di Kasir** atau **Transfer/QRIS**. Pesanan mendapat nomor `ORD-YYYYMMDD-XXXX`. Kalau customer punya reservasi di tanggal yang sama, pesanan otomatis terhubung ke reservasi tersebut. |
| **Reservasi Meja** (`/reservasi`)                 | Pilih tanggal (minimal H+1), jam kedatangan (16:00, 17:00, 18:30, atau 19:30), jumlah orang (1–10), meja, dan catatan. Sistem menolak meja yang sudah dibooking atau kapasitas yang kurang. Reservasi mendapat kode `RES-YYYYMMDD-XXXX`.                                                                                                |
| **Denah Meja** (`/denah-meja`)                    | Denah visual meja yang **tersedia** dan **terisi** untuk tanggal dan jam tertentu. Klik meja yang tersedia untuk langsung membuka form reservasi.                                                                                                                                                                                       |
| **Pembayaran QRIS/Transfer** (`/pembayaran/{id}`) | Menampilkan QRIS kafe, rekening cadangan, total tagihan, dan hitung mundur batas waktu (default 60 menit). Customer mengunggah foto bukti bayar (JPG/PNG, maksimal 2 MB). Pesanan yang tidak dibayar sampai batas waktu otomatis dibatalkan.                                                                                            |
| **Riwayat** (`/riwayat`)                          | Daftar reservasi dan pesanan beserta statusnya, rincian item, dan status pembayaran. Ada tombol **Bayar Sekarang** atau **Unggah Ulang Bukti** kalau bukti sebelumnya ditolak.                                                                                                                                                          |

### 3.3 Fitur Kasir

| Fitur                                       | Keterangan                                                                                                                                                                                                                         |
| ------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Pesanan Masuk** (`/cashier/pesanan`)      | Kartu pesanan berisi nomor, customer, tanggal dihidangkan, reservasi terkait, rincian menu, dan total. Bisa diurutkan berdasarkan prioritas pembayaran, waktu pesanan, atau tanggal dihidangkan.                                   |
| **Status pesanan**                          | Diubah lewat dropdown: Pending, Preparing, Ready, Completed, Cancelled. Pada tanggal dihidangkan, pesanan Pending otomatis menjadi **Preparing**.                                                                                  |
| **Verifikasi pembayaran**                   | Pesanan dengan bukti bayar tampil paling atas dengan label **PERLU VERIFIKASI** dan foto buktinya. Kasir bisa **Konfirmasi Pembayaran**, **Tolak Bukti Bayar** dengan alasan, atau **Batalkan Pembayaran** kalau salah konfirmasi. |
| **Ketersediaan Menu** (`/cashier/menu`)     | Menandai menu **Sold Out** untuk hari ini atau **Tersedia Lagi**. Status sold out otomatis hilang keesokan harinya.                                                                                                                |
| **Daftar Reservasi** (`/cashier/reservasi`) | Semua reservasi dengan kode booking, nama dan nomor HP customer, meja, jadwal, dan jumlah tamu. Status diubah lewat dropdown: Pending, Confirmed, Completed, Canceled. Reservasi yang dibatalkan membuat mejanya tersedia kembali. |

### 3.4 Fitur Owner

| Fitur                                                      | Keterangan                                                                                                                                                                            |
| ---------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Manajemen Kategori** (`/owner/menu`)                     | Tambah, edit, dan hapus kategori. Kategori yang berisi menu yang sudah pernah dipesan tidak bisa dihapus.                                                                             |
| **Manajemen Menu**                                         | Tambah dan edit menu (kategori, nama, harga, deskripsi, gambar), aktifkan/nonaktifkan, serta hapus menu yang belum pernah dipesan.                                                    |
| **Menu Populer**                                           | Memilih maksimal 4 menu aktif yang tampil di showcase beranda.                                                                                                                        |
| **Laporan Pemesanan** (`/owner/laporan-pemesanan`)         | Total pendapatan, jumlah transaksi, rata-rata nilai pesanan, grafik pendapatan 7 hari terakhir, dan daftar transaksi. Hanya menghitung pesanan yang sudah lunas dan tidak dibatalkan. |
| **Laporan Reservasi** (`/owner/laporan-reservasi`)         | Total reservasi, total tamu, reservasi selesai, tingkat batal, dan tabel detail reservasi.                                                                                            |
| **Filter periode laporan**                                 | Hari Ini, Kemarin, Minggu Ini, dan Bulan Ini.                                                                                                                                         |
| **Export laporan**                                         | Unduh laporan sesuai periode dalam format **PDF** (A4, dengan kop, ringkasan, dan nomor halaman) atau **Excel** (.xlsx, dengan format Rupiah yang tetap bisa dihitung).               |
| **Pengaturan Pembayaran** (`/owner/pengaturan-pembayaran`) | Mengunggah gambar QRIS asli, mengatur rekening bank cadangan, dan batas waktu pembayaran (5–1440 menit).                                                                              |

### 3.5 Alur Status

**Pesanan:** `Pending` → `Preparing` → `Ready` → `Completed`, atau `Cancelled`.

**Pembayaran:** `Belum Bayar` → `Menunggu Verifikasi` (setelah bukti diunggah) → `Lunas` (dikonfirmasi kasir).

**Reservasi:** `Pending` (Menunggu) → `Confirmed` (Dikonfirmasi) → `Completed` (Selesai), atau `Canceled` (Batal, meja tersedia kembali).

---

## 4. Tata Cara Menjalankan Aplikasi

### 4.1 Kebutuhan

| Perangkat lunak | Versi                                                                                 |
| --------------- | ------------------------------------------------------------------------------------- |
| PHP             | 8.2 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `gd`, `zip`, `fileinfo` |
| Composer        | 2.x                                                                                   |
| Node.js dan npm | Node 20 atau lebih baru                                                               |
| MySQL           | 8.x (sudah termasuk di **Laragon** atau **XAMPP**)                                    |
| Git             | Untuk mengambil kode dari GitHub                                                      |

### 4.2 Langkah Instalasi (pertama kali)

Jalankan semua perintah dari folder projek.

1. **Ambil kode projek.**

    ```bash
    git clone https://github.com/ayhayys/PROJECT-POJOK-CAFE.git
    cd PROJECT-POJOK-CAFE
    ```

2. **Pasang dependensi PHP dan JavaScript.**

    ```bash
    composer install
    npm install
    ```

3. **Buat file konfigurasi.** Salin `.env.example` menjadi `.env`, lalu buat kunci aplikasi.

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. **Atur koneksi database** di file `.env`:

    ```env
    APP_NAME="Pojok Cafe"
    APP_URL=http://127.0.0.1:8000

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=db_kafe_ramadhan
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    Isi `DB_PASSWORD` kalau MySQL di komputer kamu memakai password.

5. **Nyalakan MySQL.** Buka Laragon lalu klik **Start All**, atau buka XAMPP Control Panel lalu klik **Start** pada MySQL.

6. **Buat database** bernama `db_kafe_ramadhan` lewat HeidiSQL (Laragon) atau phpMyAdmin (XAMPP).

7. **Isi database.** Pilih salah satu:
    - **Pakai data lengkap (disarankan).** Import file `database/db_kafe_ramadhan.sql` ke database `db_kafe_ramadhan` lewat HeidiSQL atau phpMyAdmin. File ini berisi menu, kategori, meja, dan akun contoh.
    - **Mulai dari kosong.** Jalankan migrasi dan seeder. Cara ini hanya membuat tabel serta akun owner dan kasir. Akun customer dibuat lewat halaman `/register`. Menu, kategori, dan meja perlu ditambahkan sendiri.
        ```bash
        php artisan migrate --seed
        ```
        Kalau memakai data lengkap, tetap jalankan `php artisan migrate` setelah import untuk memastikan semua tabel terbaru sudah ada.

8. **Hubungkan folder gambar** agar foto menu bisa tampil.

    ```bash
    php artisan storage:link
    ```

9. **Build tampilan** (CSS dan JavaScript).
    ```bash
    npm run build
    ```

### 4.3 Menjalankan Aplikasi

1. Pastikan MySQL sudah menyala.
2. Jalankan server Laravel:
    ```bash
    php artisan serve
    ```
3. Buka **http://127.0.0.1:8000** di browser.
4. Untuk menghentikan server, tekan `Ctrl + C` di terminal.

Kalau sedang mengubah tampilan, jalankan `npm run dev` di terminal kedua supaya perubahan CSS langsung terlihat. Setelah selesai, hentikan `npm run dev` lalu jalankan `npm run build` lagi.

### 4.4 Akun Contoh

| Peran    | Email                    | Password      |
| -------- | ------------------------ | ------------- |
| Owner    | `owner@pojok-cafe.com`   | `owner123`    |
| Kasir    | `cashier@pojok-cafe.com` | `cashier123`  |
| Customer | `customer@example.com`   | `customer123` |

Akun owner dan kasir dibuat oleh seeder. Akun customer contoh hanya ada kalau database diisi dari file `database/db_kafe_ramadhan.sql`. Akun ini hanya untuk percobaan. Ganti password-nya sebelum aplikasi dipakai sungguhan atau dibagikan secara online.

### 4.5 Menjalankan Pengujian

```bash
php artisan test tests/Feature/Cafe
```

Pengujian memakai database SQLite di memori, jadi tidak mengubah data di MySQL.
