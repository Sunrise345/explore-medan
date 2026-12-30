<?php
require __DIR__.'/includes/auth.php';
if(isLoggedIn()) redirect('index.php');
$register=$register??false;
$created = !$register && !POST && isset($_SESSION['created_email']);
$email = $created ? $_SESSION['created_email'] : trim(input('email'));
unset($_SESSION['created_email']);
$errors = [];
if (POST) {
    $password = input('password');
    if ($email === '') {
        $errors['email'] = 'Masukkan alamat email Anda.';
    } elseif (strlen($email)>190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Periksa format email. Contoh yang benar adalah nama@contoh.com.';
    }
    if ($password === '') {
        $errors['password'] = 'Masukkan kata sandi Anda.';
    } elseif (strlen($password)<8 || ($register && !preg_match("/^.{8,}$/usD",$password))) {
        $errors['password'] = 'Kata sandi terlalu pendek. Gunakan minimal 8 karakter.';
    } elseif (strlen($password)>72 || str_contains($password,"\0")) {
        $errors['password'] = 'Gunakan kata sandi hingga 72 byte tanpa karakter NUL.';
    }
    if (!$errors) {
        try {
            if ($register) {
                queryDB('INSERT INTO users(email,password) VALUES (?,?)',[$email,password_hash($password,PASSWORD_DEFAULT)]);
                $_SESSION['created_email']=$email;
                redirect('login.php');
            }
            $user=queryDB('SELECT * FROM users WHERE email=?',[$email])->fetch();
            if (!$user) {
                $errors['email']='Email belum terdaftar. Periksa ejaannya atau daftar untuk membuat akun.';
            } elseif (!password_verify($password,$user['password'])) {
                $errors['password']='Kata sandi salah. Periksa huruf besar dan kecil, lalu coba lagi.';
            } else {
                session_regenerate_id(true);
                $_SESSION=['user_id'=>$user['id'],'role'=>$user['role']];
                redirect($user['role']==='admin'?'admin/':'index.php');
            }
        } catch (PDOException $ex) {
            if ($register && ($ex->errorInfo[1]??0)==1062) {
                $errors['email']='Email sudah terdaftar. Silakan masuk atau gunakan email lain.';
            } else {
                error_log($ex->getMessage());
                $errors['service']='Layanan akun sedang tidak tersedia. Coba lagi beberapa saat lagi.';
            }
        }
    }
}
function feedbackAttributes($name,$errors) {
    if (!isset($errors[$name])) return '';
    return 'aria-invalid="true" aria-describedby="feedback-'.$name.'"'.
        (array_key_first($errors)===$name?' autofocus':'');
}
$title=$register?'Daftar':'Masuk';
page($title,'auth');
?>
<main class="welcome">
<section><small>SUMATERA UTARA &nbsp; / &nbsp; INDONESIA</small>
<h1>Medan,<br>Where Every<br>Story <em>Begins.</em></h1></section>
<form method="post" class="panel" novalidate>
<small>EXPLORE MEDAN</small>
<h2><?=$register?'Buat akun':'Selamat datang'?></h2>
<?php if ($errors): ?>
<div role="alert" style="background:#42292b;color:#ffe0dc;border-left:3px solid #ff998a;padding:12px 16px;border-radius:8px;font-size:14px;line-height:1.55">
<?php foreach ($errors as $field=>$message): ?>
<div id="feedback-<?=e($field)?>"><?=e($message)?></div>
<?php endforeach ?>
</div>
<?php elseif ($created): ?>
<p role="status" style="background:#193b33;color:#ccf5e3;border-left:3px solid #76d9ab;padding:12px 16px;border-radius:8px">Akun berhasil dibuat. Masukkan kata sandi untuk masuk.</p>
<?php else: ?>
<p><?=$register?'Daftar untuk menjelajahi Medan.':'Masuk untuk menjelajahi Medan.'?></p>
<?php endif ?>
<?=token()?>
<label>Email<input required type="email" autocomplete="email" name="email" <?=feedbackAttributes('email',$errors)?> maxlength="190" value="<?=e($email)?>"></label>
<label>Kata sandi<input required type="password" minlength="8" maxlength="72" name="password" <?=feedbackAttributes('password',$errors)?> autocomplete="<?=$register?'new':'current'?>-password"></label>
<button><?=$title?> &nbsp; →</button>
<p><?=$register?'Sudah punya akun? <a href="login.php">Masuk</a>':'Belum punya akun? <a href="register.php">Daftar</a>'?></p>
</form></main>
