<?php requireAdmin(); ?>
<h2 id="hasil"><?=e($label)?> (<?=count($rows)?>)</h2>
<p role="status" style="color:<?=$error?'#ffb4aa':'#9ae3bb'?>"><?=e($error ?: $notice)?></p>
<?php if($highlight): ?><a href="#data-<?=$highlight?>">Lihat data tersimpan ↓</a><?php endif ?>
<div class="manage">
<form class="panel" method="post" action="index.php?m=<?=$table?><?=$id?'&amp;id='.$id:''?>#hasil" <?php if(isset($fields['image'])): ?>enctype="multipart/form-data"<?php endif ?>>
<h3><?=$id?'Edit':'Tambah'?> <?=strtolower($label)?></h3>
<?=token()?>
<?php foreach($fields as $key=>$title):
$value=POST?input($key):($record[$key]??''); ?>
<label><?=$title?>
<?php if(isset($choices[$key])): ?>
<select name="<?=$key?>"><option value="">Pilih…</option>
<?php foreach($choices[$key] as $k=>$text): ?>
<option value="<?=e((string)$k)?>" <?=(string)$k===(string)$value?'selected':''?>><?=e($text)?></option>
<?php endforeach ?></select>
<?php elseif(in_array($key,['description','content'])): ?>
<textarea required name="<?=$key?>" rows="6" maxlength="10000"><?=e($value)?></textarea>
<?php else: ?>
<input required name="<?=$key?>" maxlength="120" value="<?=e($value)?>">
<?php endif ?></label>
<?php if($key==='image'): ?>
<label>Atau unggah WebP pengganti (maks. 2 MB)<input type="file" name="photo" accept="image/webp"></label>
<?php endif; endforeach ?>
<button type="submit">Simpan</button> <a href="?m=<?=$table?>">Batal</a></form>
<section>
<?php foreach($rows as $r): $url="?m=$table&amp;id=".$r['id']; ?>
<div class="row" id="data-<?=$r['id']?>" <?=$highlight==$r['id']?'style="border-left:3px solid var(--gold);padding-left:12px;background:#d4ad5914"':''?>>
<?php if(isset($r['image'])): ?><img width="68" alt="" src="<?=photo($r['image'])?>"><?php endif ?>
<span><?=e($r[array_key_first($fields)])?>
<?php foreach(['category_id','destination_id'] as $key) if(isset($r[$key])) echo '<br>'.e($choices[$key][$r[$key]]??''); ?></span>
<a href="<?=$url?>#hasil">Edit</a>
<form action="<?=$url?>#hasil" method="post" data-remove="<?=$table==='destinations'?'Hapus destinasi? Artikel dan foto terkait harus dipindahkan atau dihapus dahulu.':'Hapus data ini?'?>">
<?=token()?><button class="outline" name="action" value="delete">Hapus</button></form></div>
<?php endforeach ?>
</section></div>
