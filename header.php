<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nalbur Hirdavat E-Ticaret</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="logo">NALBUR<span>PRO</span></div>
    <nav>
        <a href="index.php">Ana Sayfa</a>
        <a href="products.php">Ürünler</a>
        <a href="cart.php">Sepet</a>
        <?php if (!empty($_SESSION['musteri_id'])): ?>
            <a href="my_orders.php">Siparişlerim</a>
            <a href="quote_request.php">Teklif İste</a>
            <a href="auth/logout.php">Çıkış</a>
        <?php else: ?>
            <a href="auth/login.php">Giriş</a>
            <a href="auth/register.php">Üye Ol</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
