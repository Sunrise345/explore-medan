# EXPLORE MEDAN - TAHAP 2

## Teknologi

PHP Native, MySQL, PDO, HTML, CSS dan JavaScript.

## Instalasi

1. Salin folder explore-medan ke C:/xampp/htdocs/
2. Aktifkan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin/
4. Gunakan instalasi database baru.
5. Impor database/explore_medan.sql satu kali.
6. Jangan mengimpor ulang schema.sql atau seed.sql.
7. Jalankan pemeriksaan database sebelum registrasi.
8. Buka http://localhost/explore-medan/

## Pemeriksaan

Jalankan melalui Command Prompt.

cd /d C:\xampp\htdocs\explore-medan
C:\xampp\php\php.exe database\cek.php

## Database

users                 = 0
categories            = 4
destinations          = 4
articles              = 4
destination_images    = 8

## Catatan

Konfigurasi database berada di config/database.php.

Skema baru tidak memigrasikan database lama.

Artikel dan foto terkait harus dipindahkan atau
dihapus sebelum destinasi dapat dihapus.

Alamat destinasi masih menunggu data terverifikasi.
