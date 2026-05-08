document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('liveSearch');
    if (search) {
        search.addEventListener('keyup', async () => {
            const q = search.value.trim();
            const box = document.getElementById('searchResults');
            if (q.length < 2) { box.innerHTML = ''; return; }
            const res = await fetch('ajax/search_products.php?q=' + encodeURIComponent(q));
            const data = await res.json();
            box.innerHTML = data.map(item => `<a href="product.php?id=${item.urun_id}">${item.urun_adi} <small>${item.marka_adi}</small></a>`).join('');
        });
    }
});

async function addToCart() {
    const varyasyon = document.getElementById('varyasyonSelect').value;
    const adet = document.getElementById('adet').value;
    const form = new FormData();
    form.append('varyasyon_id', varyasyon);
    form.append('adet', adet);
    const res = await fetch('ajax/add_to_cart.php', { method: 'POST', body: form });
    const data = await res.json();
    document.getElementById('cartMessage').innerText = data.message;
}

async function updateCart(sepetDetayId, adet) {
    const form = new FormData();
    form.append('sepet_detay_id', sepetDetayId);
    form.append('adet', adet);
    await fetch('ajax/update_cart.php', { method: 'POST', body: form });
    location.reload();
}
