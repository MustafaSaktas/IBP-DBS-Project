<?php
require '../config/db.php'; session_start(); header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['musteri_id'])) { echo json_encode(['ok'=>false, 'message'=>'Lütfen giriş yapın.']); exit; }
$varyasyon_id = (int)($_POST['varyasyon_id'] ?? 0); $adet = max(1, (int)($_POST['adet'] ?? 1));
$stmt = $pdo->prepare("SELECT sepet_id FROM sepet WHERE musteri_id=? AND durum='aktif' LIMIT 1");
$stmt->execute([$_SESSION['musteri_id']]); $sepet = $stmt->fetch();
if (!$sepet) { $pdo->prepare('INSERT INTO sepet (musteri_id) VALUES (?)')->execute([$_SESSION['musteri_id']]); $sepet_id = $pdo->lastInsertId(); } else { $sepet_id = $sepet['sepet_id']; }
$stmt = $pdo->prepare('INSERT INTO sepet_detay (sepet_id, varyasyon_id, adet) VALUES (?,?,?) ON DUPLICATE KEY UPDATE adet = adet + VALUES(adet)');
$stmt->execute([$sepet_id, $varyasyon_id, $adet]);
echo json_encode(['ok'=>true, 'message'=>'Ürün sepete eklendi.']);
?>
