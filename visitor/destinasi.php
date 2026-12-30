<?php
const BASE='../';
require __DIR__.'/../includes/auth.php';
requireLogin();
$id=filter_input(INPUT_GET,'kategori',FILTER_VALIDATE_INT)?:0;
page('Destinasi');
?>
<main><small>JELAJAHI MEDAN</small><h1>Destinasi</h1>
<div class="filters">
<a <?=!$id?'aria-current="true"':''?> class="<?=$id?'outline':'gold'?>" href="?">Semua</a>
<?php foreach(queryDB('SELECT * FROM categories ORDER BY name') as $c): ?>
<a <?=$id==$c['id']?'aria-current="true"':''?> class="<?=$id==$c['id']?'gold':'outline'?>" href="?kategori=<?=$c['id']?>"><?=e($c['name'])?></a>
<?php endforeach ?></div>
<div class="grid"><?php cards(destinations($id))?></div></main>
