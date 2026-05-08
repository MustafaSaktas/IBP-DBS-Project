USE nalbur_eticaret;

INSERT INTO musteri (ad, soyad, email, telefon, sifre_hash, adres, musteri_tipi) VALUES
('Ali', 'Yilmaz', 'ali@example.com', '05551234567', SHA2('123456', 256), 'Karabuk Merkez', 'bireysel'),
('Can', 'İpteş', 'caniptes2003@gmail.com', '05340364865', SHA2('1234567', 256), 'Adana Merkez', 'bireysel'),
('Oz Insaat', NULL, 'satinalma@ozinsaat.com', '03704111111', SHA2('123456', 256), 'Organize Sanayi Bolgesi', 'kurumsal');

INSERT INTO bireysel_musteri (musteri_id, tc_no) VALUES (1, '12345678901', 2, '10203040506);
INSERT INTO kurumsal_musteri (musteri_id, firma_unvani, vergi_no, vergi_dairesi, iskonto_orani)
VALUES (2, 'Oz Insaat Ltd. Sti.', '1234567890', 'Karabuk', 12.50);

INSERT INTO yonetici (ad, soyad, email, sifre_hash, rol)
VALUES ('Admin', 'Kullanici', 'admin@nalbur.com', SHA2('admin123', 256), 'admin');

INSERT INTO kategori (kategori_adi, ust_kategori_id) VALUES
('El Aletleri', NULL), ('Tornavida', 1), ('Pense', 1),
('Yapi Malzemeleri', NULL), ('Yapi Kimyasallari', 4),
('Boya ve Yalitim', NULL), ('Hirdavat', NULL), ('Vida ve Civata', 7),
('Is Guvenligi', NULL);

INSERT INTO marka (marka_adi, aciklama) VALUES
('Bosch', 'Elektrikli el aletleri'), ('Stanley', 'El aletleri'),
('Filli Boya', 'Boya urunleri'), ('Sika', 'Yapi kimyasallari'), ('Generic', 'Genel hirdavat');

INSERT INTO urun (kategori_id, marka_id, urun_adi, aciklama, temel_fiyat, teknik_ozellik) VALUES
(2, 2, 'Duz Tornavida', 'Kaymaz sapli duz tornavida', 85.00, 'Krom vanadyum celik'),
(8, 5, 'Sunta Vidası', 'Cok amacli sunta vidası', 0.75, 'Galvaniz kaplama'),
(6, 3, 'Ic Cephe Boyasi', 'Silikonlu mat ic cephe boyasi', 780.00, '15 L, mat gorunum'),
(5, 4, 'Derz Dolgusu', 'Seramik derz dolgu malzemesi', 145.00, '5 kg, suya dayanikli'),
(9, 5, 'Is Eldiveni', 'Kaymaz is eldiveni', 55.00, 'Lateks kaplama');

INSERT INTO urun_varyasyon (urun_id, varyasyon_adi, renk, ebat, agirlik, fiyat, stok_kodu) VALUES
(1, '5x100 mm', NULL, '5x100', NULL, 85.00, 'TRN-5100'),
(1, '6x150 mm', NULL, '6x150', NULL, 110.00, 'TRN-6150'),
(2, '3.5x30 mm', NULL, '3.5x30', '1 kg', 95.00, 'VDA-3530-1KG'),
(2, '4x40 mm', NULL, '4x40', '1 kg', 105.00, 'VDA-4040-1KG'),
(3, 'Beyaz 15L', 'Beyaz', NULL, '15 L', 780.00, 'BYA-BYZ-15'),
(4, 'Gri 5kg', 'Gri', NULL, '5 kg', 145.00, 'DRZ-GRI-5'),
(5, 'L beden', 'Siyah', 'L', NULL, 55.00, 'ELD-SYH-L');

INSERT INTO stok (varyasyon_id, stok_miktari, kritik_stok_miktari) VALUES
(1, 35, 5), (2, 12, 5), (3, 150, 20), (4, 7, 10), (5, 18, 5), (6, 2, 5), (7, 45, 10);

INSERT INTO urun_dokuman (urun_id, dokuman_adi, dosya_yolu, dokuman_tipi)
VALUES (3, 'Ic Cephe Boyasi Teknik Föy', 'uploads/boya_teknik_foy.pdf', 'PDF');

INSERT INTO siparis (musteri_id, siparis_tarihi, siparis_durumu, toplam_tutar)
VALUES (1, NOW() - INTERVAL 5 DAY, 'odendi', 195.00);
INSERT INTO siparis_detay (siparis_id, varyasyon_id, adet, birim_fiyat, ara_toplam)
VALUES (1, 1, 1, 85.00, 85.00), (1, 2, 1, 110.00, 110.00);
INSERT INTO odeme (siparis_id, odeme_tipi, odeme_durumu, taksit_sayisi, odeme_tarihi, odeme_tutari)
VALUES (1, 'kredi_karti', 'basarili', 1, NOW() - INTERVAL 5 DAY, 195.00);
INSERT INTO kargo (siparis_id, kargo_firmasi, takip_no, kargo_durumu, gonderim_tarihi)
VALUES (1, 'Yurtici Kargo', 'YK123456789', 'cikis_yapti', NOW() - INTERVAL 4 DAY);
