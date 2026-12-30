<?php

declare(strict_types=1);

const BASE = '../';

require __DIR__ . '/../includes/auth.php';

requireLogin();

/*
|--------------------------------------------------------------------------
| Halaman 403 untuk pengunjung
|--------------------------------------------------------------------------
*/

if ($_SESSION['role'] !== 'admin') {

    http_response_code(403);

?>

    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1">

        <title>Akses Ditolak | Explore Medan</title>

        <link
            rel="stylesheet"
            href="../assets/css/admin.css">
    </head>

    <body class="denied">

        <main>

            <b>✧ EXPLORE MEDAN</b>

            <h1>403 · Akses Ditolak</h1>

            <p>
                Halaman ini hanya dapat dibuka
                oleh administrator.
            </p>

            <form
                method="post"
                action="../logout.php">

                <?= token() ?>

                <a
                    class="btn"
                    href="../index.php">
                    Kembali ke Beranda
                </a>

                <button type="submit">
                    Keluar
                </button>

            </form>

        </main>

    </body>

    </html>

<?php

    exit;
}

requireAdmin();

/*
|--------------------------------------------------------------------------
| Konfigurasi modul administrator
|--------------------------------------------------------------------------
*/

$modules = [

    'categories' => [
        'Kategori',
        'name' => 'Nama kategori'
    ],

    'destinations' => [
        'Destinasi',
        'name' => 'Nama destinasi',
        'category_id' => 'Kategori',
        'description' => 'Deskripsi',
        'image' => 'Foto utama'
    ],

    'articles' => [
        'Artikel',
        'title' => 'Judul',
        'destination_id' => 'Destinasi',
        'content' => 'Isi artikel'
    ],

    'destination_images' => [
        'Galeri',
        'caption' => 'Keterangan',
        'destination_id' => 'Destinasi',
        'image' => 'Foto'
    ]

];

/*
|--------------------------------------------------------------------------
| Validasi menu
|--------------------------------------------------------------------------
*/

$table = $_GET['m'] ?? '';

if (
    !is_string($table)
    ||
    (
        $table !== ''
        &&
        !isset($modules[$table])
    )
) {

    http_response_code(404);

    exit('Menu tidak ditemukan.');
}

/*
|--------------------------------------------------------------------------
| Mengambil identitas administrator
|--------------------------------------------------------------------------
*/

$admin = queryDB(

    'SELECT name, email
     FROM users
     WHERE id = ?',

    [$_SESSION['user_id']]

)->fetch();

/*
|--------------------------------------------------------------------------
| Pengelolaan modul dan dashboard
|--------------------------------------------------------------------------
*/

if ($table) {

    require __DIR__ . '/includes/manage.php';

    $first = array_key_first($fields);

    $relation = isset($fields['category_id'])
        ? 'category_id'
        : 'destination_id';

    $url = 'index.php?m=' . $table;
} else {

    $latest = queryDB(

        'SELECT
            d.id,
            d.name,
            c.name AS category,

            (
                SELECT COUNT(*)
                FROM articles a
                WHERE a.destination_id = d.id
            ) AS articles,

            (
                SELECT COUNT(*)
                FROM destination_images g
                WHERE g.destination_id = d.id
            ) AS photos

        FROM destinations d

        JOIN categories c
            ON c.id = d.category_id

        ORDER BY
            d.created_at DESC,
            d.id DESC

        LIMIT 5'

    )->fetchAll();
}

$title = $table ? $label : 'Dashboard';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <title>
        <?= e($title) ?> | Explore Medan
    </title>

    <link
        rel="stylesheet"
        href="../assets/css/admin.css">

</head>

<body class="layout">

    <!-- =========================================
     SIDEBAR ADMINISTRATOR
========================================== -->

    <aside>

        <b>✧ EXPLORE MEDAN</b>

        <nav aria-label="Administrasi">

            <?php
            foreach (
                ['' => ['Dashboard']] + $modules
                as $key => $module
            ):
            ?>

                <a
                    href="index.php?m=<?= $key ?>"

                    <?= $table === $key
                        ? 'aria-current="page"'
                        : ''
                    ?>>

                    <?= $module[0] ?>

                </a>

            <?php endforeach; ?>

        </nav>

        <a href="../index.php">
            Lihat website ↗
        </a>

    </aside>

    <!-- =========================================
     KONTEN UTAMA
========================================== -->

    <main>

        <!-- HEADER ADMIN -->

        <header>

            <div>

                <small>ADMINISTRATOR</small>

                <br>

                <?= e(
                    $admin['name']
                        ?: $admin['email']
                ) ?>

            </div>

            <form
                method="post"
                action="../logout.php">

                <?= token() ?>

                <button type="submit">
                    Keluar
                </button>

            </form>

        </header>

        <!-- JUDUL HALAMAN -->

        <h1 id="hasil">

            <?= e($title) ?>

        </h1>

        <?php if (!$table): ?>

            <!-- =================================
             KARTU STATISTIK
        ================================== -->

            <div class="stats">

                <?php
                foreach ($modules as $key => $module):
                ?>

                    <a
                        class="box"
                        href="?m=<?= $key ?>">

                        <?= $module[0] ?> ↗

                        <strong>

                            <?= (int) queryDB(
                                "SELECT COUNT(*) FROM $key"
                            )->fetchColumn() ?>

                        </strong>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- =================================
             DESTINASI TERBARU
        ================================== -->

            <section class="box">

                <header>

                    <h2>Destinasi Terbaru</h2>

                    <a
                        class="btn"
                        href="?m=destinations#editor">
                        + Tambah destinasi
                    </a>

                </header>

                <table>

                    <thead>

                        <tr>
                            <th>Destinasi</th>
                            <th>Artikel</th>
                            <th>Foto</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($latest as $d): ?>

                            <tr>

                                <td>

                                    <a
                                        href="?m=destinations&amp;id=<?= $d['id'] ?>#editor">

                                        <?= e($d['name']) ?>

                                    </a>

                                    <small>

                                        <?= e($d['category']) ?>

                                    </small>

                                </td>

                                <td>

                                    <?= (int) $d['articles'] ?>

                                </td>

                                <td>

                                    <?= (int) $d['photos'] ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

                <?php if (!$latest): ?>

                    <p>Belum ada destinasi.</p>

                <?php endif; ?>

            </section>

        <?php else: ?>

            <!-- =================================
             NOTIFIKASI
        ================================== -->

            <?php if ($error || $notice): ?>

                <p
                    role="status"
                    class="box <?= $error ? 'danger' : '' ?>">

                    <?= e($error ?: $notice) ?>

                </p>

            <?php endif; ?>

            <!-- =================================
             AREA PENGELOLAAN DATA
        ================================== -->

            <div class="work">

                <!-- FORM TAMBAH DAN EDIT -->

                <form
                    class="box"
                    id="editor"
                    method="post"
                    enctype="multipart/form-data"

                    action="<?= $url ?><?= $id
                                            ? '&amp;id=' . $id
                                            : ''
                                        ?>#hasil">

                    <?= token() ?>

                    <h2>

                        <?= $id ? 'Edit' : 'Tambah' ?>

                        <?= strtolower($label) ?>

                    </h2>

                    <?php

                    foreach ($fields as $key => $title):

                        $value = POST
                            && input('action') !== 'delete'

                            ? input($key)

                            : ($record[$key] ?? '');

                    ?>

                        <label>

                            <?= e($title) ?>

                            <?php if (isset($choices[$key])): ?>

                                <select
                                    name="<?= $key ?>"

                                    <?= $key === 'image'
                                        ? ''
                                        : 'required'
                                    ?>>

                                    <option value="">
                                        Pilih…
                                    </option>

                                    <?php

                                    foreach (
                                        $choices[$key]
                                        as $k => $text
                                    ):

                                    ?>

                                        <option
                                            value="<?= e((string) $k) ?>"

                                            <?= (string) $k === (string) $value
                                                ? 'selected'
                                                : ''
                                            ?>>

                                            <?= e($text) ?>

                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            <?php elseif (
                                in_array(
                                    $key,
                                    ['description', 'content'],
                                    true
                                )
                            ): ?>

                                <textarea
                                    name="<?= $key ?>"
                                    rows="6"
                                    maxlength="10000"
                                    required><?= e($value) ?></textarea>

                            <?php else: ?>

                                <input
                                    type="text"
                                    name="<?= $key ?>"
                                    required
                                    maxlength="120"
                                    value="<?= e($value) ?>">

                            <?php endif; ?>

                        </label>

                        <!-- UPLOAD DAN PREVIEW FOTO -->

                        <?php if ($key === 'image'): ?>

                            <label>

                                Atau unggah WebP (maks. 2 MB)

                                <input
                                    type="file"
                                    name="photo"
                                    accept="image/webp">

                            </label>

                            <img
                                id="preview"
                                hidden
                                alt="Pratinjau foto">

                        <?php endif; ?>

                    <?php endforeach; ?>

                    <button
                        class="btn"
                        type="submit">
                        Simpan
                    </button>

                    <a href="<?= $url ?>">
                        Batal
                    </a>

                </form>

                <!-- =================================
                 TABEL DATA
            ================================== -->

                <section class="box">

                    <h2>

                        Daftar <?= strtolower($label) ?>

                        (<?= count($rows) ?>)

                    </h2>

                    <!-- PENCARIAN -->

                    <input
                        type="search"
                        id="search"
                        placeholder="Cari data…"
                        aria-label="Cari data">

                    <table>

                        <thead>

                            <tr>

                                <th>

                                    <?= e($fields[$first]) ?>

                                </th>

                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody id="list">

                            <?php

                            foreach ($rows as $r):

                                $link = $url
                                    . '&amp;id='
                                    . (int) $r['id'];

                            ?>

                                <tr
                                    class="<?= $highlight == $r['id']
                                                ? 'marked'
                                                : ''
                                            ?>">

                                    <td>

                                        <?php if (!empty($r['image'])): ?>

                                            <img
                                                loading="lazy"
                                                src="<?= e(photo($r['image'])) ?>"
                                                alt="">

                                        <?php endif; ?>

                                        <?= e($r[$first]) ?>

                                        <?php if (
                                            isset($fields[$relation])
                                        ): ?>

                                            <small>

                                                <?= e(
                                                    $choices[$relation][$r[$relation]]
                                                        ?? ''
                                                ) ?>

                                                <?= !empty($r['is_cover'])
                                                    ? ' · Sampul'
                                                    : ''
                                                ?>

                                            </small>

                                        <?php endif; ?>

                                    </td>

                                    <td>

                                        <!-- EDIT -->

                                        <a
                                            href="<?= $link ?>#editor">
                                            Edit
                                        </a>

                                        <!-- HAPUS -->

                                        <form
                                            method="post"
                                            action="<?= $link ?>#hasil"
                                            data-name="<?= e($r[$first]) ?>">

                                            <?= token() ?>

                                            <button
                                                type="submit"
                                                class="danger"
                                                name="action"
                                                value="delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                    <p
                        id="empty"
                        <?= $rows ? 'hidden' : '' ?>>
                        Tidak ada data yang cocok.
                    </p>

                </section>

            </div>

        <?php endif; ?>

    </main>

    <!-- =========================================
     JAVASCRIPT ADMINISTRATOR
========================================== -->

    <script>
        /*
|--------------------------------------------------------------------------
| Pencarian data langsung
|--------------------------------------------------------------------------
*/

        const search = document.querySelector('#search');

        search?.addEventListener('input', () => {

            const keyword = search.value
                .trim()
                .toLowerCase();

            let total = 0;

            const rows = document.querySelectorAll(
                '#list tr'
            );

            for (const row of rows) {

                const text = row.cells[0]
                    .textContent
                    .toLowerCase();

                row.hidden = !text.includes(keyword);

                if (!row.hidden) {
                    total++;
                }
            }

            document.querySelector('#empty').hidden =
                total > 0;

        });


        /*
        |--------------------------------------------------------------------------
        | Konfirmasi penghapusan
        |--------------------------------------------------------------------------
        */

        const deleteForms = document.querySelectorAll(
            '[data-name]'
        );

        for (const form of deleteForms) {

            form.onsubmit = () => {

                return confirm(

                    'Hapus “' +
                    form.dataset.name +
                    '”? Tindakan ini tidak dapat dibatalkan.'

                );

            };

        }


        /*
        |--------------------------------------------------------------------------
        | Preview foto
        |--------------------------------------------------------------------------
        */

        const preview = document.querySelector('#preview');

        if (preview) {

            const select = document.querySelector(
                'select[name="image"]'
            );

            const upload = document.querySelector(
                'input[name="photo"]'
            );

            let local;

            function showPreview() {

                if (local) {
                    URL.revokeObjectURL(local);
                }

                const file = upload.files[0];

                local = file ?
                    URL.createObjectURL(file) :
                    null;

                preview.hidden = !file && !select.value;

                if (preview.hidden) {

                    preview.removeAttribute('src');

                } else {

                    preview.src = local ||
                        '../assets/images/' +
                        encodeURIComponent(select.value);

                }
            }

            select.onchange = () => {

                upload.value = '';

                showPreview();

            };

            upload.onchange = showPreview;

            showPreview();
        }
    </script>

</body>

</html>