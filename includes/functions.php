<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function input($key){
    return is_string($_POST[$key]??null)?$_POST[$key]:'';
}
function queryDB($sql,$params=[]){
    $stmt=getDatabaseConnection()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function token(){
    return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">';
}
function page($title,$class=''){
    $b=BASE;
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' | Explore Medan</title><link rel="stylesheet" href="'.$b.'assets/css/app.css"><script defer src="'.$b.'assets/js/app.js"></script><body class="'.$class.'"><header><a class="brand" href="'.$b.'index.php"><i>✧</i> EXPLORE MEDAN</a>';
    if(isLoggedIn()){
        echo '<nav>';
        foreach(['index.php'=>'Beranda','visitor/destinasi.php'=>'Destinasi','visitor/galeri.php'=>'Galeri'] as $url=>$label)
            echo '<a '.(($class==='detail'?'Destinasi':$title)===$label?'aria-current="page"':'').' href="'.$b.$url.'">'.$label.'</a>';
        if($_SESSION['role']==='admin') echo '<a href="'.$b.'admin/">Dashboard</a>';
        echo '</nav><form method="post" action="'.$b.'logout.php">'.token().'<button class="outline">Keluar</button></form>';
    }
    echo '</header>';
}

function photo($file){
    return BASE.'assets/images/'.rawurlencode(basename($file));
}
const DESTINATION_SQL = 'SELECT d.*, c.name AS category,
    (SELECT g.image_path FROM destination_images g
     WHERE g.destination_id=d.id
     ORDER BY g.is_cover DESC, g.id LIMIT 1) AS image
    FROM destinations d JOIN categories c ON c.id=d.category_id';

function destinations($category=0){
    $sql=DESTINATION_SQL;
    return queryDB($sql.($category?' WHERE c.id=?':'').' ORDER BY d.id',$category?[$category]:[])->fetchAll();
}
function cards($items){
    foreach($items as $i=>$d){ ?>
    <a class="card" href="<?=BASE?>visitor/detail.php?id=<?=$d['id']?>">
    <?php if($d['image']): ?><img <?=$i>1?'loading="lazy"':''?> src="<?=photo($d['image'])?>" alt=""><?php endif ?>
    <small><?=e($d['category'])?></small><strong><?=e($d['name'])?></strong></a>
    <?php }
    if(!$items) echo '<p>Belum ada destinasi.</p>';
}
function gallery($id=null){
    $rows=queryDB('SELECT g.*,d.name FROM destination_images g JOIN destinations d ON d.id=g.destination_id'.($id?' WHERE d.id=?':'').' ORDER BY g.id',$id?[$id]:[])->fetchAll();
    echo '<div class="grid gallery">';
    foreach($rows as $r){
        $caption=trim($r['caption']??''); ?>
    <figure><button type="button" class="zoom" aria-haspopup="dialog" aria-label="Perbesar foto <?=e($r['name'].' '.$caption)?>"><img loading="lazy" src="<?=photo($r['image_path'])?>" alt="<?=e($r['caption'])?>"></button>
    <figcaption><a href="detail.php?id=<?=$r['destination_id']?>"><?=e($r['name'])?></a><?php if($caption!==''): ?> · <span><?=e($caption)?></span><?php endif ?></figcaption></figure>
    <?php }
    if(!$rows) echo '<p>Belum ada foto.</p>';
    ?></div>
    <dialog class="viewer" aria-labelledby="photo-title" aria-describedby="photo-caption">
        <button autofocus aria-label="Tutup foto" class="close">×</button>
        <img alt="">
        <div class="legend" aria-live="polite" aria-atomic="true">
            <small id="position"></small>
            <strong id="photo-title"></strong>
            <span id="photo-caption"></span>
        </div>
        <button class="prev" aria-label="Foto sebelumnya">←</button>
        <button class="next" aria-label="Foto berikutnya">→</button>
    </dialog>
    <?php
}
