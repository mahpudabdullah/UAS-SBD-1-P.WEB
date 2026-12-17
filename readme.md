# Gym Majapahit — Sistem Manajemen Gym

Aplikasi web manajemen operasional **Gym Majapahit** untuk mengelola data pelanggan, keanggotaan (member), personal trainer (PT), transaksi pembayaran, serta dashboard statistik dan grafik. Proyek ini dibuat untuk memenuhi tugas UAS mata kuliah **Sistem Basis Data** dan **Pemrograman Web**.

## Fitur Utama

* **Dashboard Statistik & Grafik**
  * Ringkasan total pelanggan, member aktif, personal trainer, total transaksi, dan total pendapatan.
  * Grafik batang **Pendapatan per Metode Bayar** (`Tunai`, `QRIS`, `Transfer`).
  * Grafik donat **Pelanggan per Jenis Kunjungan** (`Member`, `Harian`).
  * Tombol *Refresh Data & Grafik* untuk memperbarui data secara langsung.
* **Manajemen Data (CRUD)**
  * **Pelanggan:** Tambah, edit, dan hapus data pelanggan (`Harian` / `Member`).
  * **Personal Trainer:** Kelola data pelatih, spesialisasi, kontak, dan tarif per sesi.
  * **Member:** Kelola paket keanggotaan, periode aktif, dan status member (`Aktif`, `Nonaktif`, `Kedaluwarsa`).
  * **Transaksi:** Catat transaksi kunjungan harian, pendaftaran/perpanjangan member, serta sesi PT dengan berbagai metode pembayaran.

## Struktur Direktori

```text
UAS-SBD-1-P.WEB/
├── backend/
│   ├── dashboard_stats.php   # Endpoint statistik & data grafik
│   ├── member_crud.php       # Operasi CRUD tabel member
│   ├── pelanggan_crud.php    # Operasi CRUD tabel pelanggan
│   ├── proses.php            # Pemrosesan logika backend
│   ├── pt_crud.php           # Operasi CRUD tabel pt
│   └── transaksi_crud.php    # Operasi CRUD tabel transaksi
├── config/
│   └── koneksi.php           # Konfigurasi koneksi database MySQL
├── frontend/
│   └── index.php             # Halaman utama & dashboard aplikasi
├── db_gym.sql                # Skema & data awal database db_gym
├── index.php                 # Redirect otomatis dari root ke folder frontend/
├── LAPORAN PRAKTIKUM UAS BASDAT 3.pdf
└── readme.md                 # 

Teknologi yang Digunakan
Backend: PHP Native

Database: MySQL (db_gym)

Frontend: HTML, CSS, JavaScript

Lingkungan Lokal: Laragon (Apache & MySQL)

## Anggota Kelompok

* **Muhamad Mahpud Abdullah**
* **Banna Mahardika**
* **Syam Adjie**