<?php
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../config/database.php';
$stmt=getDatabaseConnection()->prepare("UPDATE users SET role='admin' WHERE email=?");
$stmt->execute([$argv[1]??'']);
echo $stmt->rowCount()?"Admin aktif. Masuk ulang.\n":"Email tidak ditemukan atau sudah admin.\n";
