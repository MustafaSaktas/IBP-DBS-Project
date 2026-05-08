<?php
require 'config/db.php'; session_start(); include 'header.php';
if (empty($_SESSION['musteri_id'])) { echo '<p>Teklif talebi için giriş yapmalısınız.</p>'; include 'footer.php'; exit; }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO teklif_talebi (musteri_id, aciklama) VALUES (?, ?)');
    $stmt->execute([$_SESSION['musteri_id'], $_POST['aciklama']]);
    $message = 'Teklif talebiniz merkeze iletildi.';
}
?>
<h1>Toplu Alım İçin Teklif İste</h1>
<?php if($message): ?><p class="success"><?= $message ?></p><?php endif; ?>
<form method="post" class="auth-form">
    <textarea name="aciklama" required placeholder="İhtiyaç duyduğunuz ürünleri, adetleri ve teslimat bilgisini yazınız."></textarea>
    <button class="btn" type="submit">Teklif Talebi Gönder</button>
</form>
<?php include 'footer.php'; ?>
