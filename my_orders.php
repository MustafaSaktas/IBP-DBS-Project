<?php
require 'config/db.php'; session_start(); include 'header.php';
if (empty($_SESSION['musteri_id'])) { echo '<p>Giriş yapmalısınız.</p>'; include 'footer.php'; exit; }
$stmt = $pdo->prepare('SELECT s.*, k.kargo_firmasi, k.takip_no, k.kargo_durumu FROM siparis s LEFT JOIN kargo k ON s.siparis_id=k.siparis_id WHERE s.musteri_id=? ORDER BY s.siparis_tarihi DESC');
$stmt->execute([$_SESSION['musteri_id']]);
?>
<h1>Siparişlerim</h1>
<table class="table"><tr><th>No</th><th>Tarih</th><th>Durum</th><th>Tutar</th><th>Kargo</th></tr>
<?php foreach($stmt as $s): ?><tr><td><?= $s['siparis_id'] ?></td><td><?= $s['siparis_tarihi'] ?></td><td><?= $s['siparis_durumu'] ?></td><td><?= number_format($s['toplam_tutar'],2) ?> TL</td><td><?= $s['kargo_firmasi'] ?> <?= $s['takip_no'] ?> <?= $s['kargo_durumu'] ?></td></tr><?php endforeach; ?>
</table>
<?php include 'footer.php'; ?>
