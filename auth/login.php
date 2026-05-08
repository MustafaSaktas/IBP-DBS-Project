<?php
require '../config/db.php'; session_start(); $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM musteri WHERE email=? AND sifre_hash=?');
    $stmt->execute([$_POST['email'], sha_password($_POST['sifre'])]);
    $musteri = $stmt->fetch();
    if ($musteri) { $_SESSION['musteri_id'] = $musteri['musteri_id']; $_SESSION['musteri_tipi'] = $musteri['musteri_tipi']; header('Location: ../index.php'); exit; }
    $error = 'E-posta veya şifre hatalı.';
}
include '../header.php';
?>
<h1>Giriş Yap</h1>
<?php if($error): ?><p class="alert"><?= $error ?></p><?php endif; ?>
<form method="post" class="auth-form" onsubmit="return validateLoginForm()">
    <input name="email" id="email" type="email" placeholder="E-posta" required>
    <input name="sifre" id="sifre" type="password" placeholder="Şifre" required>
    <button class="btn" type="submit">Giriş</button>
</form>
<?php include '../footer.php'; ?>
