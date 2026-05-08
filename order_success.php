<?php include 'header.php'; ?>
<h1>Siparişiniz Alındı</h1>
<p>Sipariş numaranız: <?= htmlspecialchars($_GET['id'] ?? '') ?></p>
<a class="btn" href="my_orders.php">Siparişlerimi Gör</a>
<?php include 'footer.php'; ?>
