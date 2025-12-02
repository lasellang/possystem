
🚀 NEXUS POS - AI-Powered Point of Sale

![alt text](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)


![alt text](https://img.shields.io/badge/Google%20Gemini-AI%201.5%20Flash-8E75B2?style=for-the-badge&logo=google&logoColor=white)


![alt text](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

NEXUS POS adalah sistem kasir modern (Point of Sale) berbasis web yang dilengkapi dengan kecerdasan buatan (Artificial Intelligence). Dibangun dengan framework Laravel, aplikasi ini tidak hanya mencatat transaksi, tetapi juga membantu pemilik bisnis menganalisis performa toko dan melakukan manajemen stok otomatis melalui pemindaian struk belanja.

Aplikasi ini menggunakan antarmuka Premium Dark Mode dengan gaya Glassmorphism yang elegan dan responsif.

✨ Fitur Unggulan
🤖 Kecerdasan Buatan (AI Integration)

AI Business Consultant: Analisis otomatis performa bisnis (omset, profit, stok) dengan saran strategis dari Google Gemini AI.

Interactive Chat: Diskusi lanjutan dengan AI mengenai strategi bisnis berdasarkan data real-time toko.

Smart Receipt Scanner (OCR): Scan foto struk belanja supplier, AI akan otomatis mendeteksi nama produk, harga, jumlah, dan menentukan kategori secara otomatis.

🏪 Point of Sale (Kasir)

Interface kasir yang cepat dan user-friendly.

Support Barcode Scanner & Pencarian Cepat.

Keranjang belanja interaktif (AJAX).

Cetak Struk Transaksi (PDF Thermal Support).

Multi Metode Pembayaran (Tunai, Transfer, QRIS, E-Wallet).

📦 Manajemen Produk & Stok

CRUD Produk Lengkap dengan Gambar.

Manajemen Kategori.

History Stok (Stock Movement): Mencatat setiap barang masuk/keluar.

Alert Stok Menipis visual.

💰 Keuangan & Akuntansi Sederhana

Pencatatan Pemasukan & Pengeluaran Operasional.

Manajemen Multi-Rekening (Kas Tunai, Bank, dll).

Laporan Arus Kas (Cashflow).

Manajemen Hutang & Piutang dengan pencatatan cicilan.

📊 Laporan & Analytics

Dashboard Interaktif dengan Grafik Chart.js.

Laporan Penjualan Harian/Bulanan.

Top Selling Products & Categories.

Export Excel Lengkap (Multi-sheet: Penjualan, Keuangan, Hutang).

🛠️ Teknologi yang Digunakan

Backend: Laravel 10.x

Database: MySQL 8.0

Frontend: Blade Templates, Vanilla JavaScript (Tanpa Framework JS berat).

Styling: Custom CSS (Dark Mode, Glassmorphism, Animations), FontAwesome 6.

AI Engine: Google Gemini API (Model gemini-1.5-flash).

Libraries:

barryvdh/laravel-dompdf (Cetak PDF)

maatwebsite/excel (Export Excel)

intervention/image (Image Processing)

⚙️ Persyaratan Sistem

Sebelum menginstall, pastikan komputer Anda memiliki:

PHP >= 8.1

Composer

MySQL Database

Koneksi Internet (Untuk fitur AI)

🚀 Panduan Instalasi (Step-by-Step)

Ikuti langkah-langkah ini di terminal/command prompt:

1. Clone Repository
code
Bash
download
content_copy
expand_less
git clone https://github.com/username-anda/nexus-pos.git
cd nexus-pos
2. Install Dependencies
code
Bash
download
content_copy
expand_less
composer install
3. Setup Environment (.env)

Duplikat file contoh .env dan buat konfigurasi baru:

code
Bash
download
content_copy
expand_less
cp .env.example .env
php artisan key:generate

Buka file .env dan sesuaikan konfigurasi database dan API Key Google Anda:

code
Env
download
content_copy
expand_less
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexus_pos_db
DB_USERNAME=root
DB_PASSWORD=

# Dapatkan API Key Gratis di: https://aistudio.google.com/
GEMINI_API_KEY="paste_api_key_google_anda_disini"
4. Migrasi Database & Seeding

Perintah ini akan membuat tabel dan mengisi data sampel (Admin default):

code
Bash
download
content_copy
expand_less
php artisan migrate:fresh --seed
5. Setup Storage (Penting untuk Gambar)
code
Bash
download
content_copy
expand_less
php artisan storage:link
6. Jalankan Aplikasi
code
Bash
download
content_copy
expand_less
php artisan serve

Buka browser dan akses: http://localhost:8000

👤 Akun Demo (Default Seeder)

Gunakan akun ini untuk login pertama kali:

Email: admin@pos.com

Password: password

(Anda juga bisa mendaftar akun baru melalui halaman Register)

📖 Cara Menggunakan Fitur AI
1. AI Business Analysis

Masuk ke menu AI Analysis.

Klik tombol "Mulai Analisis Sekarang".

Tunggu beberapa detik, AI akan membaca data transaksi 30 hari terakhir.

Gunakan kolom chat di bawah hasil analisis untuk bertanya lebih lanjut (Contoh: "Buatkan strategi diskon untuk produk kopi").

2. Scan Struk Otomatis

Masuk ke menu Produk.

Klik tombol hijau "Scan Struk AI".

Upload foto struk belanja dari supplier.

AI akan mengekstrak data (Nama, Harga, Qty) dan menebak Kategori.

Verifikasi data di tabel, lalu klik "Simpan Semua ke Stok".

📸 Screenshot

(Tempatkan screenshot aplikasi Anda di sini)

Login Page (Dark Mode)

Dashboard Utama

Halaman Kasir (POS)

Hasil Analisis AI

❓ Troubleshooting (Masalah Umum)

Q: Error cURL error 60: SSL certificate problem saat menggunakan AI?
A: Ini masalah sertifikat lokal PHP. Solusi cepat di development:
Buka app/Http/Controllers/AnalysisController.php dan ProductController.php, tambahkan opsi verify => false pada request Http (Tidak disarankan untuk Production).
Atau download cacert.pem dan setting di php.ini.

Q: Error 404 Not Found dari Google Gemini API?
A: Pastikan Anda menggunakan model yang benar di Controller. Kode saat ini menggunakan gemini-1.5-flash pada endpoint v1beta atau v1. Pastikan API Key Anda valid dan billing (jika pakai kuota berbayar) aman.

Q: Gambar produk tidak muncul?
A: Pastikan Anda sudah menjalankan php artisan storage:link.

📄 Lisensi

Proyek ini bersifat Open Source di bawah lisensi MIT.

Dibuat dengan ❤️ menggunakan Laravel & AI.