<?php
require __DIR__.'/includes/auth.php';
requireLogin();
$items=destinations();
page('Beranda','home');
if(!$items) exit('<main>Belum ada destinasi.</main>');
?>
<main class="stage">
<div class="stories">
<?php foreach($items as $i=>$d): ?>
<section <?=$i?'hidden':''?>>
<?php if($d['image']): ?><img class="back" <?=$i?'loading="lazy"':'fetchpriority="high"'?> alt="" src="<?=photo($d['image'])?>"><?php endif ?>
<small>MEDAN &nbsp; / &nbsp; <?=e($d['category'])?></small>
<h1><?=e($d['name'])?></h1>
<p><?=e($d['description'])?></p>
<a class="gold" href="visitor/detail.php?id=<?=$d['id']?>">Lihat destinasi &nbsp; →</a>
</section>
<?php endforeach ?>
</div>
<div class="rail">
<div class="track"><?php cards(array_merge(array_slice($items,1),[$items[0]]))?></div>
<div class="controls">
<button aria-label="Sebelumnya">←</button><button aria-label="Berikutnya">→</button>
<progress aria-label="Posisi destinasi" value="1" max="<?=count($items)?>"></progress><b aria-live="polite">01</b> / <?=sprintf('%02d',count($items))?>
</div></div></main>
<footer>Medan, Where Every Story Begins.</footer>
