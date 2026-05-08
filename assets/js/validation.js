function validateLoginForm() {
    const email = document.getElementById('email').value.trim();
    const sifre = document.getElementById('sifre').value.trim();
    if (!email.includes('@')) { alert('Geçerli bir e-posta giriniz.'); return false; }
    if (sifre.length < 6) { alert('Şifre en az 6 karakter olmalıdır.'); return false; }
    return true;
}

function validateRegisterForm() {
    const pass = document.getElementById('sifre').value;
    if (pass.length < 6) { alert('Şifre en az 6 karakter olmalıdır.'); return false; }
    return true;
}

function toggleCorporateFields() {
    const type = document.getElementById('musteriTipi').value;
    document.getElementById('corporateFields').style.display = type === 'kurumsal' ? 'block' : 'none';
}
