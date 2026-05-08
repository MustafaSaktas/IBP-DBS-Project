<?php require 'config/db.php'; include 'header.php'; ?>
<section class="hero">
    <div>
        <h1>Profesyonel Nalbur ve Hırdavat Ürünleri</h1>
        <p>El aletlerinden yapı kimyasallarına, boya ürünlerinden iş güvenliğine kadar binlerce ürün.</p>
        <a class="btn" href="products.php">Ürünleri İncele</a>
    </div>
</section>
<section class="search-box">
    <input type="text" id="liveSearch" placeholder="Ürün, marka veya kategori ara...">
    <div id="searchResults" class="search-results"></div>
</section>
<section class="cards">
    <article><h3>B2C Satış</h3><p>Ev kullanıcıları ve ustalar için hızlı alışveriş.</p></article>
    <article><h3>B2B Teklif</h3><p>Kurumsal müşteriler için özel iskonto ve teklif talebi.</p></article>
    <article><h3>Stok Takibi</h3><p>Kritik stok uyarıları ve varyasyon bazlı takip.</p></article>
</section>
<?php include 'footer.php'; ?>
