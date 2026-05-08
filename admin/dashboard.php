<?php
require '../config/db.php'; session_start(); include '../header.php';
if (empty($_SESSION['yonetici_id'])) { echo '<p>Yönetici girişi gerekli.</p>'; include '../footer.php'; exit; }
$kritik = $pdo->query('SELECT u.urun_adi, v.varyasyon_adi, s.stok_miktari, s.kritik_stok_miktari FROM stok s JOIN urun_varyasyon v ON s.varyasyon_id=v.varyasyon_id JOIN urun u ON v.urun_id=u.urun_id WHERE s.stok_miktari <= s.kritik_stok_miktari')->fetchAll();
$teklifler = $pdo->query('SELECT t.*, m.ad, m.email FROM teklif_talebi t JOIN musteri m ON t.musteri_id=m.musteri_id ORDER BY t.teklif_tarihi DESC')->fetchAll();
?>
<h1>Yönetici Paneli</h1>
<h2>Kritik Stok Uyarıları</h2>
<table class="table"><tr><th>Ürün</th><th>Varyasyon</th><th>Stok</th><th>Kritik</th></tr><?php foreach($kritik as $k): ?><tr><td><?= $k['urun_adi'] ?></td><td><?= $k['varyasyon_adi'] ?></td><td><?= $k['stok_miktari'] ?></td><td><?= $k['kritik_stok_miktari'] ?></td></tr><?php endforeach; ?></table>
<h2>Teklif Talepleri</h2>
<table class="table"><tr><th>Müşteri</th><th>Email</th><th>Tarih</th><th>Durum</th><th>Açıklama</th></tr><?php foreach($teklifler as $t): ?><tr><td><?= $t['ad'] ?></td><td><?= $t['email'] ?></td><td><?= $t['teklif_tarihi'] ?></td><td><?= $t['teklif_durumu'] ?></td><td><?= htmlspecialchars($t['aciklama']) ?></td></tr><?php endforeach; ?></table>
<?php include '../footer.php'; ?>
