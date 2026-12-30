# Master Prompt Explore Medan — Versi Aset Manual

Bangun website Explore Medan menggunakan PHP Native, MySQL, HTML, CSS, dan JavaScript Vanilla melalui Apache XAMPP.

Gunakan gambar referensi website sebagai inspirasi komposisi visual. Gunakan aset gambar proyek yang saya masukkan manual ke folder `assets/images/`. Jangan menggunakan gambar internet, placeholder, atau gambar hasil generate.

## Aturan aset

- Semua gambar destinasi dibaca dari `assets/images/`.
- Path gambar harus relatif terhadap proyek.
- Jangan mengarang nama file.
- Jika nama file belum diketahui, tampilkan daftar file yang perlu saya masukkan terlebih dahulu.
- Gunakan aset asli untuk hero, kartu destinasi, detail destinasi, dan galeri.

## Ruang lingkup

Sistem hanya mencakup destinasi, kategori, artikel terkait destinasi, galeri foto, autentikasi, dashboard administrator, dan CRUD. Jangan menambahkan kuliner, transaksi, reservasi, pemesanan tiket, pembayaran, rating, peta, portal berita umum, atau aktor ketiga.

## Aktor

Administrator mengelola destinasi, kategori, artikel, galeri, gambar, login, dan logout. Pengunjung melakukan registrasi, login, logout, melihat beranda, daftar destinasi, filter kategori, detail destinasi, artikel terkait, dan galeri. Pengunjung wajib login sebelum mengakses informasi utama.

## Visual

Gunakan gaya modern, elegan, sinematik, overlay gelap, hero besar, kartu destinasi, navigasi panah, aksen emas, dan desain responsif. Palet warna `#17191C`, `#30343B`, `#D4AD59`, `#F2EDE3`, dan `#FFFFFF`. Tagline `Medan, Where Every Story Begins.`

## Database

Gunakan database `explore_medan` dengan tabel `users`, `categories`, `destinations`, `articles`, dan `destination_images`. Gunakan PDO prepared statements, foreign key, password hashing, session, role authorization, CSRF token, validasi server-side, escaping output, dan validasi upload.

## Urutan kerja

Kerjakan secara bertahap. Tahap 1 membuat struktur folder dan file dasar. Tahap 2 membuat database dan SQL. Tahap 3 membuat autentikasi. Tahap 4 membuat dashboard. Tahap 5 membuat CRUD. Tahap 6 membuat frontend pengunjung. Tahap 7 mengintegrasikan aset. Tahap 8 melakukan pengujian Black Box.

Pada setiap tahap, tampilkan nama file, lokasi file, isi file lengkap, instruksi menjalankan, dan pemeriksaan hasil. Jangan mengklaim fitur selesai sebelum benar-benar diuji.

Saya melampirkan dua file:

1. explore-medan.zip, berisi struktur proyek Tahap 1 dan seluruh aset gambar asli di folder assets/images/.
2. referensi-promotion-web.webp, sebagai acuan visual website.

Ekstrak dan pelajari seluruh isi ZIP sebelum memulai pengerjaan.

Gunakan struktur proyek yang sudah tersedia sebagai fondasi pengembangan. Periksa seluruh file, konfigurasi, struktur folder, nama aset, dan path yang digunakan.

Jangan membuat ulang proyek dari awal apabila struktur yang tersedia masih dapat digunakan.

Gunakan hanya aset gambar asli yang terdapat di dalam folder assets/images/.

Pertahankan ruang lingkup, teknologi, kebutuhan fungsional, kebutuhan nonfungsional, dan rancangan database yang tercantum dalam master prompt.

Lakukan audit terhadap Tahap 1 terlebih dahulu. Perbaiki apabila terdapat kesalahan, kemudian lanjutkan ke Tahap 2 dan tahapan berikutnya secara sistematis.

Jangan mengklaim keberhasilan implementasi atau pengujian apabila belum benar-benar dilakukan.