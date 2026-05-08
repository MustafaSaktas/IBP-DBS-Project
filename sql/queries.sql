USE nalbur_eticaret;

-- 1) JOIN iceren sorgu: Musterilerin siparislerini ve toplam tutarlarini listeleme
SELECT m.ad, m.soyad, s.siparis_id, s.siparis_tarihi, s.toplam_tutar
FROM musteri m
JOIN siparis s ON m.musteri_id = s.musteri_id;

-- 2) Alt sorgu iceren sorgu: Ortalama urun fiyatindan pahali urunleri listeleme
SELECT urun_adi, temel_fiyat
FROM urun
WHERE temel_fiyat > (SELECT AVG(temel_fiyat) FROM urun);

-- 3) GROUP BY iceren sorgu: Kategori bazinda urun sayisi
SELECT k.kategori_adi, COUNT(u.urun_id) AS urun_sayisi
FROM kategori k
LEFT JOIN urun u ON k.kategori_id = u.kategori_id
GROUP BY k.kategori_id, k.kategori_adi;

-- 4) Tarih fonksiyonu iceren sorgu: Son 30 gunde verilen siparisler
SELECT siparis_id, musteri_id, siparis_tarihi, toplam_tutar
FROM siparis
WHERE siparis_tarihi >= DATE_SUB(NOW(), INTERVAL 30 DAY);

-- 5) Karakter fonksiyonu iceren sorgu: Urun adlarini buyuk harfle listeleme
SELECT UPPER(urun_adi) AS urun_adi_buyuk, temel_fiyat
FROM urun;

-- Ek sorgu: Kritik stok seviyesinin altindaki urunler
SELECT u.urun_adi, v.varyasyon_adi, s.stok_miktari, s.kritik_stok_miktari
FROM stok s
JOIN urun_varyasyon v ON s.varyasyon_id = v.varyasyon_id
JOIN urun u ON v.urun_id = u.urun_id
WHERE s.stok_miktari <= s.kritik_stok_miktari;
