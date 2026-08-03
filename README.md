# SIM BMN (Sistem Informasi Manajemen Barang Milik Negara)

SIM BMN adalah aplikasi internal berbasis web yang dirancang untuk mendigitalkan dan mengotomatisasi tata kelola aset inventaris instansi. Sistem ini berfungsi sebagai pusat kendali data yang mengkalkulasi neraca finansial aset (nilai perolehan & penyusutan), memanajemen profil satuan kerja, serta mendigitalkan alur pelaporan kondisi barang.

## 🚀 Teknologi yang Digunakan
* **Framework:** Laravel
* **Database:** MySQL
* **Styling/UI:** Tailwind CSS
* **Interaktivitas:** Vanilla JavaScript
* **Ekspor Dokumen:** DomPDF & Maatwebsite Excel

## ✨ Fitur Unggulan
* **Manajemen Profil Satker:** Pendataan detail identitas unit kerja beserta ringkasan jumlah aset.
* **Kalkulasi Neraca Otomatis:** Penghitungan nilai perolehan dan akumulasi penyusutan seluruh aset negara.
* **Pelaporan Barang Terpadu:** Pengajuan laporan kondisi aset (rusak, hilang, mutasi) dengan unggahan bukti foto.
* **Filter Data Dinamis:** Penyaringan data ganda secara *real-time* di sisi klien menggunakan JavaScript.
* **Cetak PDF & Excel:** Ekspor data laporan dan neraca yang telah difilter ke dalam format dokumen resmi.

---

## 🛠️ Persyaratan Sistem (Prerequisites)
Sebelum menjalankan proyek ini, pastikan mesin komputer sudah terinstal persenjataan berikut:
* XAMPP (Mendukung PHP versi 8.x dan MySQL)
* Composer
* Web Browser (Google Chrome / Firefox)
* Visual Studio Code (atau Code Editor lainnya)

---

## ⚙️ Cara Instalasi dan Menjalankan Proyek (Setup Guide)

Ikuti instruksi komando di bawah ini secara berurutan untuk menghidupkan sistem di lingkungan lokal (Localhost):

**1. Hidupkan Server Lokal**
Buka XAMPP Control Panel, lalu jalankan (Start) modul **Apache** dan **MySQL**.

**2. Siapkan Database**
Buka browser dan akses `http://localhost/phpmyadmin`.
Buat database baru dengan nama `sim_bmn` (atau sesuai nama database yang digunakan).
Import file database `.sql` proyek ini ke dalam database yang baru dibuat tersebut.

**3. Buka Proyek di Terminal**
Buka folder proyek ini menggunakan Visual Studio Code.
Buka Terminal baru (tekan `Ctrl + \``).

**4. Instalasi Dependensi Sistem**
Jalankan komando berikut di terminal untuk mengunduh semua paket komponen yang dibutuhkan Laravel:
```bash
composer install
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_bmn
DB_USERNAME=root
DB_PASSWORD=

```bash
php artisan key:generate
```bash
php artisan storage:link
```bash
php artisan serve
