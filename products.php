<?php
require 'config/db.php'; include 'header.php';
$where = ['u.aktif_mi = 1']; $params = [];
if (!empty($_GET['kategori'])) { $where[] = 'u.kategori_id = ?'; $params[] = $_GET['kategori']; }
if (!empty($_GET['marka'])) { $where[] = 'u.marka_id = ?'; $params[] = $_GET['marka']; }
if (!empty($_GET['min'])) { $where[] = 'u.temel_fiyat >= ?'; $params[] = $_GET['min']; }
if (!empty($_GET['max'])) { $where[] = 'u.temel_fiyat <= ?'; $params[] = $_GET['max']; }
$sql = "SELECT u.*, k.kategori_adi, m.marka_adi FROM urun u JOIN kategori k ON u.kategori_id=k.kategori_id JOIN marka m ON u.marka_id=m.marka_id WHERE " . implode(' AND ', $where);
$stmt = $pdo->prepare($sql); $stmt->execute($params); $urunler = $stmt->fetchAll();
$kategoriler = $pdo->query('SELECT * FROM kategori ORDER BY kategori_adi')->fetchAll();
$markalar = $pdo->query('SELECT * FROM marka ORDER BY marka_adi')->fetchAll();
?>
<h1>Ürünler</h1>
<form method="get" class="filter-form">
    <select name="kategori"><option value="">Kategori</option><?php foreach($kategoriler as $k): ?><option value="<?= $k['kategori_id'] ?>"><?= htmlspecialchars($k['kategori_adi']) ?></option><?php endforeach; ?></select>
    <select name="marka"><option value="">Marka</option><?php foreach($markalar as $m): ?><option value="<?= $m['marka_id'] ?>"><?= htmlspecialchars($m['marka_adi']) ?></option><?php endforeach; ?></select>
    <input type="number" name="min" placeholder="Min fiyat">
    <input type="number" name="max" placeholder="Max fiyat">
    <button class="btn" type="submit">Filtrele</button>
</form>
<div class="product-grid">
<?php foreach($urunler as $u): ?>
    <article class="product-card">
        <h3><?= htmlspecialchars($u['urun_adi']) ?></h3>
        <p><?= htmlspecialchars($u['marka_adi']) ?> / <?= htmlspecialchars($u['kategori_adi']) ?></p>
        <strong><?= number_format($u['temel_fiyat'], 2) ?> TL</strong>
        <a class="btn secondary" href="product.php?id=<?= $u['urun_id'] ?>">Detay</a>
    </article>
<?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>
