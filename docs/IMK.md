# Rencana evaluasi IMK (belum dilakukan)

## Layar
1. Welcome `/welcome`
2. Home `/`
3. Login `/login`
4. Register `/register`
5. Search results (melalui form Home)
6. Detail (pilih hasil)
7. Data penumpang
8. Checkout
9. Booking success
10. E-ticket
11. History `/history`
12. Profile `/profile`

## Skenario tugas (gunakan data fiktif)
- T1: Cari tiket Batam Centre–HarbourFront untuk satu penumpang pada tanggal yang masih tersedia, lalu urutkan harga terendah.
- T2: Pilih salah satu jadwal, isi alias penumpang, konfirmasi simulasi, dan buka e-ticket.
- T3: Temukan kembali tiket melalui riwayat dan buka opsi cetak/simpan PDF.

Target awal: keberhasilan >=80%, waktu T2 <=3 menit, SUS >=68. Target bukan hasil.

## Rekap pengujian
Catat untuk setiap P01–P05: tugas, berhasil/tidak, durasi detik, jumlah kesalahan, catatan pengamatan. Setelah tiga tugas, minta respons SUS 1–5 untuk 10 pernyataan standar. Skor SUS = 2,5 × (jumlah penyesuaian 10 item), item ganjil = respons − 1, item genap = 5 − respons. Rata-rata skor peserta setelah pengujian. Jangan mengarang angka. Persetujuan peserta diperlukan, hindari pengumpulan identitas asli.

## Heuristik
Tiga evaluator (mahasiswa dan dua teman), periksa 10 heuristik Nielsen, catat lokasi masalah, bukti, severity 0–4 dan rekomendasi. Setelah hasil nyata, pilih minimal tiga perbaikan; simpan screenshot sebelum dan sesudah.

## Desain
Navigasi Cari tiket / Riwayat / Profil. Tombol utama 48px, fokus keyboard terlihat, label input, status dan pesan validasi, indikator progres. Warna navy #0F2744, biru #00689E, putih #FFFFFF, latar #F0F7FA, muted #435B6D. Font system-ui. Kontras warna utama harus diuji pada pasangan aktual. Wireframe dan Figma dibuat berdasarkan layar ini atau direvisi sesuai temuan. Bukti dan data asli diperlukan.
