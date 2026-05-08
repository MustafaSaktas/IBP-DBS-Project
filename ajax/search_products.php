<?php
require '../config/db.php';
$q = '%' . ($_GET['q'] ?? '') . '%';
$stmt = $pdo->prepare('SELECT u.urun_id, u.urun_adi, m.marka_adi FROM urun u JOIN marka m ON u.marka_id=m.marka_id WHERE u.urun_adi LIKE ? OR m.marka_adi LIKE ? LIMIT 8');
$stmt->execute([$q, $q]);
header('Content-Type: application/json; charset=utf-8');
echo json_encode($stmt->fetchAll());
?>
