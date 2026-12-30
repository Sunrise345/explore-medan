<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__.'/../config/database.php';
require __DIR__.'/../includes/functions.php';

function cek(bool $ok, string $label): void
{
    echo ($ok ? '[OK] ' : '[PERIKSA] ')
        . $label . PHP_EOL;

    if (!$ok) {
        exit(1);
    }
}

try {
    $db = getDatabaseConnection();

    cek(
        queryDB('SELECT DATABASE()')->fetchColumn()
        === 'explore_medan',
        'Koneksi PDO MySQL'
    );

    $tables = [
        'users' => 0,
        'categories' => 4,
        'destinations' => 4,
        'articles' => 4,
        'destination_images' => 8
    ];

    foreach ($tables as $table => $expected) {
        $total = (int)queryDB(
            "SELECT COUNT(*) FROM $table"
        )->fetchColumn();

        cek(
            $total === $expected,
            "$table = $total"
        );
    }

    $relations = queryDB(
        "SELECT COUNT(*)
         FROM information_schema.REFERENTIAL_CONSTRAINTS
         WHERE CONSTRAINT_SCHEMA=DATABASE()
         AND DELETE_RULE='RESTRICT'"
    )->fetchColumn();

    cek(
        (int)$relations === 3,
        'Tiga foreign key RESTRICT'
    );

    $destinations = destinations();

    cek(
        count($destinations) === 4,
        'Empat destinasi'
    );

    foreach ($destinations as $d) {

        $images = queryDB(
            'SELECT image_path,is_cover
             FROM destination_images
             WHERE destination_id=?',
            [$d['id']]
        )->fetchAll();

        $articles = queryDB(
            'SELECT COUNT(*)
             FROM articles
             WHERE destination_id=?',
            [$d['id']]
        )->fetchColumn();

        cek(
            count($images) === 2 &&
            array_sum(array_column($images,'is_cover')) === 1 &&
            (int)$articles === 1,
            $d['name'].' - artikel dan galeri'
        );

        foreach ($images as $image) {

            $path = $image['image_path'];

            $file = __DIR__.'/../'.$path;

            cek(
                is_file($file) &&
                (@getimagesize($file)[2] ?? null)
                === IMAGETYPE_WEBP,
                $path
            );
        }
    }

    echo PHP_EOL;
    echo "Pemeriksaan Tahap 2 selesai.";
    echo PHP_EOL;

} catch (Throwable $e) {

    fwrite(
        STDERR,
        "Periksa koneksi MySQL, PDO dan impor database."
        . PHP_EOL
    );

    exit(1);
}
