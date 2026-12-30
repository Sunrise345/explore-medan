SET NAMES utf8mb4;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('visitor','admin') NOT NULL DEFAULT 'visitor',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destinations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    address VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_destination_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE articles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    destination_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_article_destination (destination_id, id),

    CONSTRAINT fk_article_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE destination_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    destination_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) COLLATE utf8mb4_bin NOT NULL,
    caption VARCHAR(120) NOT NULL,
    is_cover TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_cover CHECK (is_cover IN (0,1)),

    INDEX idx_image_destination (
        destination_id,
        is_cover,
        id
    ),

    CONSTRAINT fk_image_destination
        FOREIGN KEY (destination_id)
        REFERENCES destinations(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;

INSERT INTO categories
(id, name, description)
VALUES
(1,'Sejarah dan Budaya',
'Bangunan dan tempat yang menyimpan sejarah serta tradisi Medan.'),

(2,'Religi',
'Tempat ibadah yang dapat dikunjungi dengan menghormati kegiatan keagamaan.'),

(3,'Ruang Publik',
'Ruang terbuka untuk beraktivitas bersama di kota.'),

(4,'Rekreasi dan Hiburan',
'Tempat untuk bersantai dan menikmati suasana kota.');

INSERT INTO destinations
(id, category_id, name, description, address)
VALUES

(1,1,'Istana Maimun',
'Di jantung Medan, warna kuning khas Melayu membingkai beranda dan deretan lengkung istana Kesultanan Deli.',
NULL),

(2,2,'Masjid Raya Medan',
'Kubah gelap dan dinding putih Masjid Raya Al-Mashun membentuk salah satu siluet paling dikenal di Medan.',
NULL),

(3,3,'Lapangan Merdeka',
'Hamparan hijau di pusat kota ini menjadi ruang untuk berjalan santai sambil mengamati wajah lama dan baru Medan.',
NULL),

(4,4,'Delipark',
'Dari cahaya gedung saat senja hingga atrium bertingkat, DeliPark memperlihatkan sisi modern kota Medan.',
NULL);

INSERT INTO articles
(destination_id, title, content)
VALUES
(1,'Membaca fasad istana dari halaman','Dari tengah halaman, ikuti garis jalan menuju tangga utama. Sayap bangunan memanjang ke kiri dan kanan, sementara atap di tengah menjulang lebih tinggi. Dari sudut halaman, deretan tiang berwarna kuning tampak berlapis dan memperlihatkan kedalaman beranda.'),
(2,'Lengkung yang berulang di Al-Mashun','Perhatikan bentuk pintu masuk utama, lalu bandingkan dengan jendela di sepanjang dinding. Lengkung yang sama muncul dalam ukuran berbeda. Saat berkunjung, kenakan pakaian sopan dan hormati pengunjung yang sedang beribadah.'),
(3,'Satu putaran di tengah Medan','Mulailah dari tepian lapangan. Saat menyusuri jalurnya, sesekali arahkan pandangan ke luar. Menara tinggi, pepohonan, dan bangunan rendah bergantian membingkai ruang terbuka ini.'),
(4,'Dua sudut pandang DeliPark','Dari kejauhan, cahaya biru pada menara terlihat jelas menjelang malam. Di atrium, garis balkon yang melengkung mengarahkan pandangan ke tengah ruangan. Bandingkan kedua sudut ini dalam galeri.');

INSERT INTO destination_images
(destination_id, caption, image_path, is_cover)
VALUES

(1,'Halaman depan istana',
'assets/images/Istana-maimun.webp',1),

(1,'Beranda kuning dari sisi taman',
'assets/images/istana-maimun (1).webp',0),

(2,'Fasad Masjid Raya',
'assets/images/masjid-raya.webp',1),

(2,'Detail kubah dan lengkung',
'assets/images/masjid-raya(1).webp',0),

(3,'Lapangan dari ketinggian',
'assets/images/lapangan-merdeka.webp',1),

(3,'Pintu masuk lapangan',
'assets/images/lapangan-merdeka(1).webp',0),

(4,'Cahaya kota saat senja',
'assets/images/delipark.webp',1),

(4,'Atrium DeliPark',
'assets/images/delipark(1).webp',0);

COMMIT;
