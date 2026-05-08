<?php
require 'config/db.php'; session_start();
if (empty($_SESSION['musteri_id'])) { header('Location: auth/login.php'); exit; }
$stmt = $pdo->prepare("SELECT sepet_id FROM sepet WHERE musteri_id=? AND durum='aktif' ORDER BY sepet_id DESC LIMIT 1");
$stmt->execute([$_SESSION['musteri_id']]); $sepet = $stmt->fetch();
if (!$sepet) { die('Sepet boş.'); }
$stmt = $pdo->prepare('SELECT sd.*, v.fiyat FROM sepet_detay sd JOIN urun_varyasyon v ON sd.varyasyon_id=v.varyasyon_id WHERE sd.sepet_id=?');
$stmt->execute([$sepet['sepet_id']]); $items = $stmt->fetchAll();
$toplam = array_sum(array_map(fn($i) => $i['adet'] * $i['fiyat'], $items));
$pdo->beginTransaction();
$stmt = $pdo->prepare('INSERT INTO siparis (musteri_id, siparis_durumu, toplam_tutar) VALUES (?, "odendi", ?)');
$stmt->execute([$_SESSION['musteri_id'], $toplam]); $siparis_id = $pdo->lastInsertId();
foreach ($items as $i) {
    $ara = $i['adet'] * $i['fiyat'];
    $pdo->prepare('INSERT INTO siparis_detay (siparis_id, varyasyon_id, adet, birim_fiyat, ara_toplam) VALUES (?,?,?,?,?)')->execute([$siparis_id, $i['varyasyon_id'], $i['adet'], $i['fiyat'], $ara]);
    $pdo->prepare('UPDATE stok SET stok_miktari = stok_miktari - ? WHERE varyasyon_id=?')->execute([$i['adet'], $i['varyasyon_id']]);
}
$pdo->prepare('INSERT INTO odeme (siparis_id, odeme_tipi, odeme_durumu, taksit_sayisi, odeme_tarihi, odeme_tutari) VALUES (?, "kredi_karti", "basarili", 1, NOW(), ?)')->execute([$siparis_id, $toplam]);
$pdo->prepare('INSERT INTO kargo (siparis_id, kargo_firmasi, kargo_durumu) VALUES (?, "Yurtici Kargo", "hazirlaniyor")')->execute([$siparis_id]);
$pdo->prepare("UPDATE sepet SET durum='siparise_donustu' WHERE sepet_id=?")->execute([$sepet['sepet_id']]);
$pdo->commit();
header('Location: order_success.php?id=' . $siparis_id); exit;
?>
