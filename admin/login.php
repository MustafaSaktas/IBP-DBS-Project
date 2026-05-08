<?php
require '../config/db.php'; session_start(); $error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM yonetici WHERE email=? AND sifre_hash=?');
    $stmt->execute([$_POST['email'], sha_password($_POST['sifre'])]);
    $admin = $stmt->fetch();
    if ($admin) { $_SESSION['yonetici_id'] = $admin['yonetici_id']; header('Location: dashboard.php'); exit; }
    $error = 'Hatalı yönetici bilgisi.';
}
include '../header.php';
?>
<h1>Yönetici Girişi</h1>
<?php if($error): ?><p class="alert"><?= $error ?></p><?php endif; ?>
<form method="post" class="auth-form"><input name="email" type="email" placeholder="E-posta"><input name="sifre" type="password" placeholder="Şifre"><button class="btn">Giriş</button></form>
<?php include '../footer.php'; ?>
