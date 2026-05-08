# Nalbur / Hırdavat E-Ticaret ve Kurumsal Web Sitesi

Bu klasör, CPE210 Veritabanı Sistemleri ve CPE212 İnternet Tabanlı Programlama ortak proje gereksinimlerine göre hazırlanmış teslim paketidir.

## İçerik
- `sql/schema.sql`: Veritabanı DDL komutları
- `sql/seed.sql`: Örnek veri girişleri
- `sql/queries.sql`: İstenen DML sorguları
- `config/db.php`: PDO veritabanı bağlantısı
- `auth/`: Giriş, kayıt ve çıkış işlemleri
- `ajax/`: Canlı arama, sepete ekleme, sepet güncelleme ve stok kontrol AJAX dosyaları
- `assets/css/style.css`: Responsive arayüz stilleri
- `assets/js/validation.js`: JS form doğrulamaları
- `assets/js/app.js`: AJAX istemci fonksiyonları
- `docs/`: ERD görseli ve rapor dosyaları

## Kurulum
1. MySQL'de `nalbur_eticaret` isimli veritabanını oluşturun.
2. Sırasıyla `sql/schema.sql` ve `sql/seed.sql` dosyalarını çalıştırın.
3. `config/db.php` içindeki kullanıcı adı ve şifreyi kendi ortamınıza göre düzenleyin.
4. Projeyi Apache/PHP sunucusunda çalıştırın.

## Demo kullanıcılar
- Bireysel müşteri: `ali@example.com` / `123456`
- Kurumsal müşteri: `satinalma@ozinsaat.com` / `123456`
- Yönetici: `admin@nalbur.com` / `admin123`
