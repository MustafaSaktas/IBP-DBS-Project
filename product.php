<?php
require 'config/db.php'; include 'header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT u.*, k.kategori_adi, m.marka_adi FROM urun u JOIN kategori k ON u.kategori_id=k.kategori_id JOIN marka m ON u.marka_id=m.marka_id WHERE u.urun_id=?');
$stmt->execute([$id]); $urun = $stmt->fetch();
if (!$urun) { echo '<p>Ürün bulunamadı.</p>'; include 'footer.php'; exit; }
$vstmt = $pdo->prepare('SELECT v.*, s.stok_miktari FROM urun_varyasyon v JOIN stok s ON v.varyasyon_id=s.varyasyon_id WHERE v.urun_id=?');
$vstmt->execute([$id]); $varyasyonlar = $vstmt->fetchAll();
$dstmt = $pdo->prepare('SELECT * FROM urun_dokuman WHERE urun_id=?'); $dstmt->execute([$id]); $dokumanlar = $dstmt->fetchAll();
?>
<section class="detail">
<h1><?= htmlspecialchars($urun['urun_adi']) ?></h1>
<p><strong>Marka:</strong> <?= htmlspecialchars($urun['marka_adi']) ?> | <strong>Kategori:</strong> <?= htmlspecialchars($urun['kategori_adi']) ?></p>
<p><?= htmlspecialchars($urun['aciklama']) ?></p>
<h3>Teknik Özellikler</h3><p><?= nl2br(htmlspecialchars($urun['teknik_ozellik'])) ?></p>
<label>Varyasyon Seç:</label>
<select id="varyasyonSelect">
<?php foreach($varyasyonlar as $v): ?>
    <option value="<?= $v['varyasyon_id'] ?>" data-stock="<?= $v['stok_miktari'] ?>"><?= htmlspecialchars($v['varyasyon_adi']) ?> - <?= number_format($v['fiyat'],2) ?> TL - Stok: <?= $v['stok_miktari'] ?></option>
<?php endforeach; ?>
</select>
<input type="number" id="adet" value="1" min="1">
<button class="btn" onclick="addToCart()">Sepete Ekle</button>
<div id="cartMessage"></div>
<?php if ($dokumanlar): ?><h3>Dokümanlar</h3><?php foreach($dokumanlar as $d): ?><a href="<?= htmlspecialchars($d['dosya_yolu']) ?>"><?= htmlspecialchars($d['dokuman_adi']) ?></a><?php endforeach; ?><?php endif; ?>
</section>
<?php include 'footer.php'; ?>
