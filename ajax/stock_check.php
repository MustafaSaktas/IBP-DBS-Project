<?php
require '../config/db.php'; header('Content-Type: application/json; charset=utf-8');
$stmt = $pdo->prepare('SELECT stok_miktari FROM stok WHERE varyasyon_id=?');
$stmt->execute([(int)($_GET['varyasyon_id'] ?? 0)]);
echo json_encode($stmt->fetch() ?: ['stok_miktari'=>0]);
?>
