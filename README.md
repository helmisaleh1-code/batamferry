# BatamFerry — Prototype IMK

Prototype Laravel 12 untuk alur pemesanan feri Batam–Singapura. Tidak terhubung ke operator atau pembayaran nyata. Seluruh data jadwal dan tarif fiktif. Gunakan identitas alias dan akun khusus demo. Jangan memasukkan paspor asli.

## Instalasi Windows

1. PHP >= 8.2, Composer, dan extension PDO SQLite aktif.
2. Di PowerShell: `cd C:\xampp2\htdocs` lalu `composer create-project laravel/laravel batamferry "^12.0"`.
3. Ekstrak paket ini dan salin **isi** folder paket ke root `batamferry`, mengganti file yang sama namanya (termasuk routes/web.php). Jangan menyalin ke TechCare.
4. Buka `.env` di VS Code. Pertahankan APP_KEY dan pengaturan lainnya. Atur APP_NAME=BatamFerry, APP_URL=http://127.0.0.1:8001, DB_CONNECTION=sqlite, SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync. Hapus DB_DATABASE lama jika ada.
5. PowerShell dari root project: `if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }`.
6. `php artisan key:generate` (hanya untuk project baru), `php artisan optimize:clear`, `php artisan migrate`, `php artisan serve --host=127.0.0.1 --port=8001`.
7. Buka http://127.0.0.1:8001. Tidak perlu npm. Laravel bawaan menyediakan migrasi users, model User, autentikasi sesi, dan dependensi Composer.
8. Opsional: set timezone aplikasi menjadi Asia/Jakarta di config/app.php; waktu jadwal demo ditampilkan sebagai waktu lokal masing-masing pelabuhan.

## Penggunaan

Pilih rute, tanggal dan jumlah penumpang > cari > urutkan > detail > nama alias > checkout > konfirmasi demo > tiket > cetak/simpan PDF lewat browser > riwayat. Akun bersifat opsional; register/login/logout benar-benar menggunakan database Laravel. Riwayat disimpan dalam sesi, bukan database permanen, dan dihapus saat logout. Tidak ada admin/operator, pembayaran nyata atau kode boarding.

## Pengujian

Jalankan `php artisan test --filter=FerryFlowTest` dengan database testing SQLite :memory: (periksa phpunit.xml sebelum menjalankan). Tes diberikan namun belum dijalankan dalam lingkungan pembuat paket karena dependensi Composer tidak tersedia. PHP dan JavaScript telah diperiksa sintaksnya. Lakukan uji di laptop.

## IMK

Lihat `docs/IMK.md` untuk skenario dan rencana evaluasi. Hasil observasi, wawancara, screenshot, SUS dan iterasi harus asli. Website ini adalah prototipe interaktif; tautan Figma dan ekspor layar tetap disiapkan sesuai instruksi dosen kecuali dosen menyetujui alternatif.

## GitHub

Jangan commit `.env`, database SQLite, vendor, node_modules atau data peserta. Periksa `git status` sebelum commit. Gunakan repo private selama pengembangan.
