CREATE DATABASE IF NOT EXISTS nalbur_eticaret CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE nalbur_eticaret;

CREATE TABLE musteri (
    musteri_id INT AUTO_INCREMENT PRIMARY KEY,
    ad VARCHAR(80) NOT NULL,
    soyad VARCHAR(80),
    email VARCHAR(120) NOT NULL UNIQUE,
    telefon VARCHAR(20),
    sifre_hash CHAR(64) NOT NULL,
    adres TEXT,
    musteri_tipi ENUM('bireysel','kurumsal') NOT NULL,
    kayit_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bireysel_musteri (
    musteri_id INT PRIMARY KEY,
    tc_no VARCHAR(11),
    FOREIGN KEY (musteri_id) REFERENCES musteri(musteri_id) ON DELETE CASCADE
);

CREATE TABLE kurumsal_musteri (
    musteri_id INT PRIMARY KEY,
    firma_unvani VARCHAR(160) NOT NULL,
    vergi_no VARCHAR(20) NOT NULL,
    vergi_dairesi VARCHAR(80) NOT NULL,
    iskonto_orani DECIMAL(5,2) DEFAULT 0,
    FOREIGN KEY (musteri_id) REFERENCES musteri(musteri_id) ON DELETE CASCADE
);

CREATE TABLE kategori (
    kategori_id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_adi VARCHAR(100) NOT NULL,
    ust_kategori_id INT NULL,
    FOREIGN KEY (ust_kategori_id) REFERENCES kategori(kategori_id) ON DELETE SET NULL
);

CREATE TABLE marka (
    marka_id INT AUTO_INCREMENT PRIMARY KEY,
    marka_adi VARCHAR(100) NOT NULL UNIQUE,
    aciklama TEXT
);

CREATE TABLE urun (
    urun_id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    marka_id INT NOT NULL,
    urun_adi VARCHAR(160) NOT NULL,
    aciklama TEXT,
    temel_fiyat DECIMAL(10,2) NOT NULL,
    teknik_ozellik TEXT,
    aktif_mi TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(kategori_id),
    FOREIGN KEY (marka_id) REFERENCES marka(marka_id)
);

CREATE TABLE urun_varyasyon (
    varyasyon_id INT AUTO_INCREMENT PRIMARY KEY,
    urun_id INT NOT NULL,
    varyasyon_adi VARCHAR(120) NOT NULL,
    renk VARCHAR(40),
    ebat VARCHAR(40),
    agirlik VARCHAR(40),
    fiyat DECIMAL(10,2) NOT NULL,
    stok_kodu VARCHAR(60) NOT NULL UNIQUE,
    FOREIGN KEY (urun_id) REFERENCES urun(urun_id) ON DELETE CASCADE
);

CREATE TABLE stok (
    stok_id INT AUTO_INCREMENT PRIMARY KEY,
    varyasyon_id INT NOT NULL UNIQUE,
    stok_miktari INT NOT NULL DEFAULT 0,
    kritik_stok_miktari INT NOT NULL DEFAULT 5,
    son_guncelleme_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (varyasyon_id) REFERENCES urun_varyasyon(varyasyon_id) ON DELETE CASCADE
);

CREATE TABLE sepet (
    sepet_id INT AUTO_INCREMENT PRIMARY KEY,
    musteri_id INT NOT NULL,
    olusturma_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP,
    durum ENUM('aktif','siparise_donustu','teklif_oldu') DEFAULT 'aktif',
    FOREIGN KEY (musteri_id) REFERENCES musteri(musteri_id) ON DELETE CASCADE
);

CREATE TABLE sepet_detay (
    sepet_detay_id INT AUTO_INCREMENT PRIMARY KEY,
    sepet_id INT NOT NULL,
    varyasyon_id INT NOT NULL,
    adet INT NOT NULL CHECK (adet > 0),
    FOREIGN KEY (sepet_id) REFERENCES sepet(sepet_id) ON DELETE CASCADE,
    FOREIGN KEY (varyasyon_id) REFERENCES urun_varyasyon(varyasyon_id),
    UNIQUE (sepet_id, varyasyon_id)
);

CREATE TABLE siparis (
    siparis_id INT AUTO_INCREMENT PRIMARY KEY,
    musteri_id INT NOT NULL,
    siparis_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP,
    siparis_durumu ENUM('hazirlaniyor','odendi','kargoda','teslim_edildi','iptal') DEFAULT 'hazirlaniyor',
    toplam_tutar DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (musteri_id) REFERENCES musteri(musteri_id)
);

CREATE TABLE siparis_detay (
    siparis_detay_id INT AUTO_INCREMENT PRIMARY KEY,
    siparis_id INT NOT NULL,
    varyasyon_id INT NOT NULL,
    adet INT NOT NULL,
    birim_fiyat DECIMAL(10,2) NOT NULL,
    ara_toplam DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (siparis_id) REFERENCES siparis(siparis_id) ON DELETE CASCADE,
    FOREIGN KEY (varyasyon_id) REFERENCES urun_varyasyon(varyasyon_id)
);

CREATE TABLE odeme (
    odeme_id INT AUTO_INCREMENT PRIMARY KEY,
    siparis_id INT NOT NULL UNIQUE,
    odeme_tipi ENUM('kredi_karti','havale','kapida_odeme') NOT NULL,
    odeme_durumu ENUM('bekliyor','basarili','basarisiz') DEFAULT 'bekliyor',
    taksit_sayisi INT DEFAULT 1,
    odeme_tarihi DATETIME,
    odeme_tutari DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (siparis_id) REFERENCES siparis(siparis_id) ON DELETE CASCADE
);

CREATE TABLE kargo (
    kargo_id INT AUTO_INCREMENT PRIMARY KEY,
    siparis_id INT NOT NULL UNIQUE,
    kargo_firmasi VARCHAR(80),
    takip_no VARCHAR(80),
    kargo_durumu ENUM('hazirlaniyor','cikis_yapti','dagitimda','teslim_edildi') DEFAULT 'hazirlaniyor',
    gonderim_tarihi DATETIME,
    teslim_tarihi DATETIME,
    FOREIGN KEY (siparis_id) REFERENCES siparis(siparis_id) ON DELETE CASCADE
);

CREATE TABLE teklif_talebi (
    teklif_id INT AUTO_INCREMENT PRIMARY KEY,
    musteri_id INT NOT NULL,
    teklif_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP,
    teklif_durumu ENUM('bekliyor','fiyatlandi','reddedildi','onaylandi') DEFAULT 'bekliyor',
    aciklama TEXT,
    FOREIGN KEY (musteri_id) REFERENCES musteri(musteri_id)
);

CREATE TABLE teklif_detay (
    teklif_detay_id INT AUTO_INCREMENT PRIMARY KEY,
    teklif_id INT NOT NULL,
    varyasyon_id INT NOT NULL,
    adet INT NOT NULL,
    talep_notu TEXT,
    FOREIGN KEY (teklif_id) REFERENCES teklif_talebi(teklif_id) ON DELETE CASCADE,
    FOREIGN KEY (varyasyon_id) REFERENCES urun_varyasyon(varyasyon_id)
);

CREATE TABLE yonetici (
    yonetici_id INT AUTO_INCREMENT PRIMARY KEY,
    ad VARCHAR(80) NOT NULL,
    soyad VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    sifre_hash CHAR(64) NOT NULL,
    rol ENUM('admin','stok','siparis') DEFAULT 'admin'
);

CREATE TABLE urun_dokuman (
    dokuman_id INT AUTO_INCREMENT PRIMARY KEY,
    urun_id INT NOT NULL,
    dokuman_adi VARCHAR(160) NOT NULL,
    dosya_yolu VARCHAR(255) NOT NULL,
    dokuman_tipi VARCHAR(40),
    FOREIGN KEY (urun_id) REFERENCES urun(urun_id) ON DELETE CASCADE
);
