# QR Restoran Masa Rezervasyon ve Dijital Menü

## İçindekiler

- [Proje Hakkında](#proje-hakkında)
- [Özellikler](#özellikler)
- [Teknolojiler](#teknolojiler)
- [Kurulum](#kurulum)
- [Yönetici Girişi](#yönetici-girişi)
- [Veritabanı](#veritabanı)
- [Güvenlik](#güvenlik)
- [Ekran Görüntüleri](#ekran-görüntüleri)

## Proje Hakkında

Bu proje Dicle Üniversitesi Ergani MYO 2026-2027 Güz Dönemi İnternet Programcılığı 2 dersi kapsamında gerçekleştirilmiştir.

Restoran müşterileri dijital menüyü inceleyebilir, uygun masayı seçip rezervasyon oluşturabilir. Yöneticiler menüyü, masaları ve rezervasyonları yönetebilir.

## Özellikler

- PDO ile güvenli MySQL bağlantısı
- Oturum tabanlı kullanıcı girişi ve çıkışı
- `password_hash()` ve `password_verify()` ile parola yönetimi
- Admin / Kullanıcı rol ayrımı
- Menü, masa ve rezervasyon için tam CRUD
- Tarih, masa ve rezervasyon durumuna göre filtreleme
- Masa kapasitesi ve rezervasyon çakışması kontrolü
- Prepared Statements, CSRF token'ı, XSS koruması ve form doğrulama
- Responsive dijital menü ve yönetim arayüzü

## Teknolojiler

- PHP 8.1+
- MySQL/MariaDB
- PDO MySQL
- HTML5, CSS3, JavaScript

## Kurulum

1. PHP 8.1 veya üzerini ve `pdo_mysql` uzantısını etkinleştirin.
2. Proje klasörünü Apache/Nginx `document_root` veya PHP çalışma dizinine yerleştirin.
3. MySQL'de veritabanını oluşturmak için `database.sql` dosyasını içe aktarın:
   ```sql
   mysql -u root -p < database.sql
   ```
4. Bağlantı bilgilerini ortam değişkenleri olarak tanımlayın:
   ```bash
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=qr_restaurant
   DB_USER=root
   DB_PASS=
   ```
5. PHP yerleşik sunucusunda çalıştırın:
   ```bash
   php -S 127.0.0.1:8000
   ```
6. Tarayıcıda `http://127.0.0.1:8000` adresini açın.

> Apache kullanıyorsanız proje kökünü `document_root` olarak ayarlayın. Alt klasörde çalıştırıldığında bağlantılar kök yollarla yapılandırıldığı için URL yeniden yazma veya sanal host kullanılması önerilir.

## Yönetici Girişi

Başlangıç verileriyle oluşturulan hesap:

- E-posta: `admin@restoran.local`
- Şifre: `password`

> İlk girişten sonra şifreyi güvenli biçimde değiştirmek veya hesabı doğrudan veritabanında güncellemek önemlidir.

## Veritabanı

Veritabanı dışa aktarımı: [database.sql](database.sql)

İlişkili tablolar:

- `users`
- `restaurant_tables`
- `menu_categories`
- `menu_items`
- `reservations`

## Güvenlik

- Tüm dinamik SQL sorguları PDO Prepared Statements ile çalıştırılır.
- Kullanıcı girişleri sunucu tarafında tür ve uzunluk doğrulamasından geçirilir.
- Çıktılar `htmlspecialchars()` ile kodlanır.
- POST işlemleri CSRF token ile korunur.
- Parolalar `password_hash()` ile saklanır.
- Oturum kimliği girişte yenilenir ve çıkışta oturum temizlenir.

## Ekran Görüntüleri

Uygulama çalıştırıldıktan sonra aşağıdaki ekranlar için görüntü alınabilir:

1. Dijital menü ve rezervasyon giriş sayfası
2. Kullanıcı kayıt ve giriş ekranları
3. Yönetici özet paneli
4. Menü, masa ve rezervasyon CRUD ekranları

