# Explore Medan Enhanced di Windows

## Pasang berdampingan

1. Ekstrak ZIP ke `C:\xampp\htdocs\`. Pastikan berkas utama berada di `C:\xampp\htdocs\explore-medan-enhanced\index.php`. Pertahankan seluruh berkas tersembunyi termasuk .htaccess.
2. Pakai XAMPP dengan Apache 2.4, PHP 8.1 atau lebih baru (kode memakai tipe never), PDO MySQL, Fileinfo dan dukungan sesi. Pastikan Apache mengizinkan .htaccess melalui AllowOverride All untuk direktori aplikasi. Folder assets/images harus bisa ditulis oleh proses PHP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel. Buka http://localhost/phpmyadmin/ dan ikuti salah satu jalur berikut.

## Pilih database

- **Instalasi baru**. Pastikan explore_medan belum ada atau kosong. Di tab Import tingkat server pilih `database/explore_medan.sql`, lalu jalankan. SQL membuat dan memilih explore_medan serta mengisi data awal tanpa akun pengguna.
- **Sudah memiliki data**. Cadangkan database dan assets/images terlebih dahulu. Jangan impor ulang SQL bawaan. Untuk pengujian terpisah, pulihkan cadangan ke database dengan nama berbeda dan salin foto terkait. Sesuaikan DB_NAME. Jika kedua aplikasi memakai database yang sama, perubahan admin terlihat di keduanya dan file gambar perlu disinkronkan.

Periksa `config/database.php`. Sesuaikan DB_HOST, DB_PORT, DB_NAME, DB_USER dan DB_PASS dengan instalasi lokal. Gunakan akun dengan izin sesuai kebutuhan aplikasi. Konfigurasi bawaan untuk pengembangan lokal. Jangan gunakan akun root tanpa kata sandi di server publik.

## Uji awal

Buka Command Prompt. Untuk database baru bernama explore_medan jalankan pemeriksaan ini sebelum mendaftarkan akun. Skrip bawaan memeriksa jumlah persis data awal sehingga hasilnya bisa berbeda pada database yang sudah digunakan.

```bat
cd /d C:\xampp\htdocs\explore-medan-enhanced
C:\xampp\php\php.exe database\cek.php
```

1. Kunjungi http://localhost/explore-medan-enhanced/ dan pilih Daftar. Buat akun pengunjung, masuk, coba carousel, kategori, artikel, galeri dan Escape. Alamat bawaan kosong sehingga tombol lokasi tersembunyi.
2. Keluar dan daftarkan akun kedua untuk administrator. Ganti email contoh dengan email akun kedua yang benar. Jalankan di direktori proyek melalui Command Prompt.

```bat
C:\xampp\php\php.exe database\admin.php admin@example.test
```

3. Masuk ulang dengan akun kedua. Coba tambah kategori dan destinasi uji, pilih Foto utama, lalu tambahkan artikel dan foto WebP melalui Galeri. Batas unggahan 2 MB dan 20 megapiksel. Hapus data uji terkait sebelum menghapus destinasi dan kategori.
4. Periksa bahwa akses web ke `/explore-medan-enhanced/database/explore_medan.sql` ditolak. Jika gagal, periksa konfigurasi Apache sebelum melanjutkan. Bila formulir menampilkan pesan sesi tidak valid, cek izin direktori session.save_path dan cookie. Aplikasi asli memakai nama cookie yang sama di localhost, gunakan profil browser berbeda untuk sesi bersamaan.
