<?php
require '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tip = $_POST['musteri_tipi'];
    $stmt = $pdo->prepare('INSERT INTO musteri (ad, soyad, email, telefon, sifre_hash, adres, musteri_tipi) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$_POST['ad'], $_POST['soyad'] ?? null, $_POST['email'], $_POST['telefon'], sha_password($_POST['sifre']), $_POST['adres'], $tip]);
    $musteri_id = $pdo->lastInsertId();
    if ($tip === 'kurumsal') {
        $stmt = $pdo->prepare('INSERT INTO kurumsal_musteri (musteri_id, firma_unvani, vergi_no, vergi_dairesi, iskonto_orani) VALUES (?,?,?,?,0)');
        $stmt->execute([$musteri_id, $_POST['firma_unvani'], $_POST['vergi_no'], $_POST['vergi_dairesi']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO bireysel_musteri (musteri_id, tc_no) VALUES (?,?)');
        $stmt->execute([$musteri_id, $_POST['tc_no'] ?? null]);
    }
    header('Location: login.php'); exit;
}
include '../header.php';
?>
<h1>Üye Ol</h1>
<form method="post" class="auth-form" onsubmit="return validateRegisterForm()">
    <input name="ad" placeholder="Ad / Firma kısa adı" required>
    <input name="soyad" placeholder="Soyad">
    <input name="email" type="email" placeholder="E-posta" required>
    <input name="telefon" placeholder="Telefon" required>
    <textarea name="adres" placeholder="Adres"></textarea>
    <select name="musteri_tipi" id="musteriTipi" onchange="toggleCorporateFields()">
        <option value="bireysel">Bireysel</option>
        <option value="kurumsal">Kurumsal</option>
    </select>
    <input name="tc_no" id="tcNo" placeholder="TC No">
    <div id="corporateFields" style="display:none">
        <input name="firma_unvani" placeholder="Firma Ünvanı">
        <input name="vergi_no" placeholder="Vergi No">
        <input name="vergi_dairesi" placeholder="Vergi Dairesi">
    </div>
    <input name="sifre" id="sifre" type="password" placeholder="Şifre" required>
    <button class="btn" type="submit">Kaydol</button>
</form>
<?php include '../footer.php'; ?>
