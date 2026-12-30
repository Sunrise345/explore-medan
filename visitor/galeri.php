<?php
const BASE='../';
require __DIR__.'/../includes/auth.php';
requireLogin();
page('Galeri');
?>
<main><small>MEDAN DALAM LENSA</small><h1>Galeri</h1><?php gallery()?></main>
