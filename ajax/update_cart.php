<?php
require '../config/db.php'; session_start(); header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['musteri_id'])) { echo json_encode(['ok'=>false]); exit; }
$detay = (int)$_POST['sepet_detay_id']; $adet = max(1, (int)$_POST['adet']);
$stmt = $pdo->prepare('UPDATE sepet_detay SET adet=? WHERE sepet_detay_id=?');
$stmt->execute([$adet, $detay]);
echo json_encode(['ok'=>true]);
?>
