<?php
const BASE='../';
require __DIR__.'/../includes/auth.php';
requireLogin();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$d=queryDB(DESTINATION_SQL.' WHERE d.id=?',[$id])->fetch();
if(!$d){http_response_code(404);page('Destinasi');exit('<main class="destination"><h2>Destinasi tidak ditemukan.</h2><a href="destinasi.php">Kembali ke daftar</a></main>');}
$address=trim($d['address']??'');
$hasAddress=preg_match('/[\p{L}\p{N}]/u',$address) && !in_array(strtolower($address),['n/a','null','belum tersedia']);
page($d['name'],'detail');
?>
<main class="destination">
<a class="backlink" href="destinasi.php">← Semua destinasi</a>
<div class="feature"><?php if($d['image']): ?><img fetchpriority="high" src="<?=photo($d['image'])?>" alt="<?=e($d['name'])?>"><?php endif ?>
<small><?=e($d['category'])?></small><h1><?=e($d['name'])?></h1></div>
<div class="overview">
    <p><?=nl2br(e($d['description']))?></p>
    <?php if($hasAddress): ?>
    <aside aria-label="Lokasi">
        <small>Alamat</small>
        <p><?=e($address)?></p>
        <a class="gold" target="_blank" rel="noopener noreferrer"
           href="https://www.google.com/maps/search/?api=1&amp;query=<?=rawurlencode($address)?>">Lihat Lokasi ↗</a>
    </aside>
    <?php endif ?>
</div>
<h2>Artikel terkait</h2>
<?php $articles=queryDB('SELECT * FROM articles WHERE destination_id=? ORDER BY id DESC',[$id])->fetchAll();
if(!$articles) echo '<p>Belum ada artikel.</p>';
foreach($articles as $a): ?>
<article><h3><?=e($a['title'])?></h3><?php foreach(preg_split('/\R\s*\R/u',trim($a['content'])) as $paragraph): ?>
<p><?=nl2br(e($paragraph))?></p>
<?php endforeach ?></article>
<?php endforeach ?>
<h2>Galeri foto</h2><?php gallery($id)?>
<a class="outline return" href="destinasi.php">← Kembali ke daftar destinasi</a>
</main>
