# Explore Medan Enhanced

Salinan proyek PHP Native dengan PDO dan MySQL. Seluruh berkas awal dipertahankan. Tidak ada migrasi, modifikasi SQL, akun bawaan baru, maupun dependensi runtime tambahan. ZIP sumber memiliki SHA-256 `cf8077b251713d1c90645ec91743f299c2139b627cd1fd78e233f4848e8491fe`.

## Perubahan per berkas

| Berkas | Implementasi |
|---|---|
| includes/functions.php | Memperluas dialog asli di gallery() untuk halaman galeri dan detail. Nama destinasi, keterangan, penghitung dan tombol berlabel. Penanda menu Destinasi juga aktif pada detail. Pemuatan foto kartu lanjutan dan galeri ditunda. |
| assets/js/app.js | Navigasi berbatas melalui tombol, panah dan geser. Escape, klik latar dan tombol tutup memulihkan fokus. Rasio foto mengikuti ukuran asli. Carousel tetap berputar dan mendukung sentuhan. |
| visitor/detail.php | Sampul prioritas tinggi, judul fleksibel, deskripsi, alamat kondisional, artikel dengan pemisahan paragraf, galeri dan tautan kembali. |
| visitor/destinasi.php | Penanda aria-current pada kategori aktif. Filter tetap menggunakan URL dan kueri server. |
| index.php | Memprioritaskan gambar awal, menunda slide lain dan memberi label indikator posisi. |
| assets/css/app.css | Variabel warna, font, ukuran sentuh, radius dan bayangan. Gradasi gelap, judul Georgia, aksen emas, kartu responsif, fokus dan transisi ringan. Kartu pratinjau tampil satu atau dua sekaligus sesuai ruang. Semua destinasi tetap tersedia lewat carousel. |
| assets/css/admin.css | Menonaktifkan transisi saat pengguna memilih reduced motion. Form, tabel dan alur CRUD tetap sama. |

## Data dan penggunaan

Keempat nilai destinations.address dalam SQL awal kosong. Ketika ada teks alamat yang layak, Lihat Lokasi membuka pencarian Google Maps menggunakan alamat yang dienkode. Aplikasi tidak memverifikasi ketepatan geografis. Form admin asli tidak mengelola alamat. Gunakan data terverifikasi melalui pengelolaan database bila diperlukan. Sampul tetap dikelola lewat Foto utama di Destinasi.

Gunakan browser modern yang mendukung dialog.showModal(). Petunjuk instalasi tersedia di INSTALLATION.md dan hasil uji di QA-REPORT.md. Folder screenshots memuat sepuluh tangkapan Chromium dari aplikasi lokal. Perlindungan .htaccess membatasi akses web ke folder ini. Buka PNG setelah ekstraksi.
