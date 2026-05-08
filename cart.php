<?php
require 'config/db.php'; session_start(); include 'header.php';
if (empty($_SESSION['musteri_id'])) { echo '<p>Sepeti görmek için giriş yapmalısınız.</p>'; include 'footer.php'; exit; }
$stmt = $pdo->prepare("SELECT s.sepet_id FROM sepet s WHERE s.musteri_id=? AND s.durum='aktif' ORDER BY s.sepet_id DESC LIMIT 1");
$stmt->execute([$_SESSION['musteri_id']]); $sepet = $stmt->fetch();
$items = [];
if ($sepet) {
    $stmt = $pdo->prepare('SELECT sd.*, u.urun_adi, v.varyasyon_adi, v.fiyat FROM sepet_detay sd JOIN urun_varyasyon v ON sd.varyasyon_id=v.varyasyon_id JOIN urun u ON v.urun_id=u.urun_id WHERE sd.sepet_id=?');
    $stmt->execute([$sepet['sepet_id']]); $items = $stmt->fetchAll();
}
$toplam = 0;
?>
<h1>Sepetim</h1>
<table class="table"><tr><th>Ürün</th><th>Varyasyon</th><th>Adet</th><th>Birim Fiyat</th><th>Toplam</th></tr>
<?php foreach($items as $i): $ara=$i['adet']*$i['fiyat']; $toplam += $ara; ?>
<tr><td><?= htmlspecialchars($i['urun_adi']) ?></td><td><?= htmlspecialchars($i['varyasyon_adi']) ?></td><td><input type="number" value="<?= $i['adet'] ?>" min="1" onchange="updateCart(<?= $i['sepet_detay_id'] ?>, this.value)"></td><td><?= number_format($i['fiyat'],2) ?> TL</td><td><?= number_format($ara,2) ?> TL</td></tr>
<?php endforeach; ?>
</table>
<h3>Genel Toplam: <?= number_format($toplam,2) ?> TL</h3>
<a class="btn" href="checkout.php">Siparişi Tamamla</a>
<?php include 'footer.php'; ?>
