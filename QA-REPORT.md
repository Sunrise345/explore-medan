# QA Explore Medan Enhanced

Pengujian lokal menggunakan PHP 8.4.27, PDO MySQL, MariaDB 11.8.9, Chromium headless dan Playwright di Linux. Rangkaian utama berjalan dengan server bawaan PHP. Apache 2.4 dengan mod_php diuji secara terpisah. Database uji diimpor dari SQL asli. Akun, unggahan dan perubahan alamat pengujian tidak disertakan dalam distribusi.

| No | Fitur | Skenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|
| 1 | Sintaks PHP | php -l seluruh sumber | Tanpa galat | 15 berkas valid | PASS |
| 2 | JavaScript | node --check dan pantau pageerror | Tanpa galat | app.js dan skrip inline admin valid, tanpa pengecualian JS selama skenario | PASS |
| 3 | CSS | Parse aturan dan deklarasi dengan tinycss2 | Tanpa kesalahan parser | app.css dan admin.css valid secara sintaks | PASS |
| 4 | Data awal | php database/cek.php sebelum registrasi | Koneksi dan relasi valid | Lima tabel, empat destinasi, empat artikel dan delapan foto WebP sesuai | PASS |
| 5 | Registrasi dan autentikasi | Daftar dua akun, promosikan satu lewat CLI, masuk dan keluar | Tujuan sesuai peran | Pengunjung masuk ke beranda, admin ke dashboard, logout kembali ke login | PASS |
| 6 | Hak akses | Buka admin tanpa sesi dan sebagai pengunjung | Redirect dan 403 | Login ditampilkan tanpa sesi, pengunjung mendapat 403 | PASS |
| 7 | CSRF | POST login dengan token salah | 403 | HTTP 403, formulir bertoken benar tetap berfungsi | PASS |
| 8 | Penyimpanan sandi | Periksa hasil registrasi dan kode login | Hash diverifikasi | Dua hash tersimpan, password_hash dan password_verify digunakan | PASS |
| 9 | PDO dan sesi | Audit kode dan bandingkan berkas | Pengamanan dipertahankan | prepare/execute, emulasi nonaktif, strict mode, HttpOnly, SameSite Lax dan regenerasi sesi tetap ada | PASS |
| 10 | Carousel | Berikutnya, sebelumnya dan geser | Posisi berubah | Indikator bergerak 1 → 2 → 1 → 2 | PASS |
| 11 | Filter | Pilih tiap kategori lalu Semua | Data dan status aktif sesuai | Satu kartu tiap kategori, empat kartu setelah reset | PASS |
| 12 | Detail | Buka empat ID, artikel, galeri dan ID tidak ada | Sesuai DB atau 404 | Nama dan artikel cocok, dua foto per ID, ID asing menghasilkan 404 | PASS |
| 13 | Alamat kosong | Empat data awal | Lokasi disembunyikan | Tidak ada panel alamat | PASS |
| 14 | Tautan Maps | Masukkan teks uji berisi & dan #, cegat jaringan eksternal | URL aman dan tab baru | Encoding, noopener noreferrer dan tab baru terkonfirmasi. Nilai dikembalikan ke NULL | PASS |
| 15 | Galeri dan detail | Telusuri 8 foto galeri dan 2 foto detail pertama | Keterangan dan sumber cocok | Seluruh pasangan sesuai, kontrol ujung dinonaktifkan | PASS |
| 16 | Dialog | Panah keyboard, tombol, Escape, tutup, klik luar | Navigasi dan tutup benar | Semua jalur berhasil, fokus kembali ke pemicu sesudah Escape | PASS |
| 17 | Aksesibilitas | Geser foto di 375 px, reduced motion, Tab | Foto berubah, animasi hilang, fokus terlihat | Indikator 2 / 8, animationName none, outline aktif | PASS |
| 18 | Kategori | Buat, baca, ubah dan hapus | Perubahan persisten | Nama baru terbaca di DB dan baris uji terhapus | PASS |
| 19 | Destinasi | Buat, baca, ubah nama dan Foto utama, hapus | Nama dan sampul sesuai | Jalur foto dan is_cover=1 sesuai, penghapusan berhasil setelah relasi dibersihkan | PASS |
| 20 | Artikel | Tambah, baca, perbarui isi dan hapus | Perubahan persisten | Isi baru terbaca dan baris terhapus | PASS |
| 21 | Galeri | Unggah WebP, ubah caption dan gambar, hapus sampul | File tersimpan dan sampul pengganti aktif | File ada, perubahan cocok, foto tersisa mendapat is_cover=1, data uji dihapus | PASS |
| 22 | Validasi | Unggah teks bernama test.webp | Ditolak | Pesan validasi WebP tampil. Pemeriksaan MIME, dimensi dan ukuran tetap ada di kode | PASS |
| 23 | Responsif | Jalankan matriks di bawah | Lebar dokumen sesuai viewport | Tidak ada overflow horizontal dokumen pada 66 kombinasi | PASS |
| 24 | Regresi | Bandingkan salinan awal dan enhanced pada database terpisah | Fungsi inti tetap berjalan | Login, logout, CRUD, carousel, filter, artikel dan dialog berhasil di kedua versi | PASS |
| 25 | Apache | Login dua peran, buka galeri, cek proteksi | Halaman berfungsi, berkas internal ditolak | Dialog dan dashboard terbuka. SQL, konfigurasi, include, dokumentasi dan screenshot mendapat 403 | PASS |
| 26 | Windows | Jalankan XAMPP di Windows | Instalasi lokal berfungsi | Lingkungan eksekusi Linux | BELUM TERUJI |
| 27 | Perangkat fisik | Safari iOS, Android fisik serta browser lain | Interaksi konsisten | Hanya Chromium dengan emulasi viewport dan input sentuh | BELUM TERUJI |
| 28 | Pencarian Maps | Verifikasi hasil geografis nyata | Hasil sesuai alamat | Data awal tanpa alamat, jaringan Maps dicegat selama uji | BELUM TERUJI |

## Matriks responsif

| Lebar CSS | Login dan daftar | Beranda, destinasi, galeri, detail | Dashboard dan empat modul | Lebar dialog galeri |
|---|---|---|---|---|
| 320 | PASS | PASS | PASS | PASS |
| 375 | PASS | PASS | PASS | PASS |
| 430 | PASS | PASS | PASS | PASS |
| 768 | PASS | PASS | PASS | PASS |
| 1366 | PASS | PASS | PASS | PASS |
| 1920 | PASS | PASS | PASS | PASS |

Pemeriksaan otomatis membandingkan scrollWidth dengan innerWidth. Sepuluh screenshot melengkapi inspeksi visual pada 375 dan 1366 px. Pengukuran lebar tidak membuktikan setiap kemungkinan teks bebas atau kombinasi zoom bebas tumpang tindih.

## Temuan dan batasan

Direktori sesi PHP lokal perlu diatur agar dapat ditulis. Pengujian Apache satu proses memakai KeepAlive Off untuk mengatasi antrean koneksi pengujian. Keduanya penyesuaian lingkungan uji. Tidak ada perubahan keamanan aplikasi. Tidak ditemukan regresi kritis dalam cakupan di atas. Pengujian ini tidak mencakup audit penetrasi, beban serentak atau seluruh kombinasi data produksi.
