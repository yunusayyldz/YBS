# YBS Projesi — Kullanıcı Yönetim Sistemi

PHP (PDO) ve MySQL/MariaDB ile yazılmış üyelik sistemi: kayıt, giriş/çıkış, profil düzenleme ve admin için kullanıcı yönetimi (listeleme, arama, düzenleme, silme).

## Kurulum (XAMPP)

1. XAMPP Control Panel'den **Apache** ve **MySQL**'i başlatın.
2. Proje klasörünü `C:\xampp\htdocs\ybs` altına koyun (ya da oraya bağlantı verin).
3. phpMyAdmin'de (`http://localhost/phpmyadmin`) **İçe aktar** sekmesinden `veritabani.sql` dosyasını çalıştırın. Bu dosya `ybs_db` veritabanını, `kullanicilar` tablosunu ve iki deneme hesabını oluşturur.
4. Tarayıcıda `http://localhost/ybs/` adresini açın.

Bağlantı bilgileri `baglan.php` içindedir (varsayılan: `root`, şifre boş).
Bağlantıyı kontrol etmek için `http://localhost/ybs/test.php` sayfasını açabilirsiniz.

## Deneme hesapları

| Kullanıcı adı | Şifre    | Rol   |
|---------------|----------|-------|
| `admin`       | `123456` | admin |
| `uye1`        | `123456` | üye   |

Giriş ekranında kullanıcı adı yerine e-posta da yazılabilir (`admin@ybs.com`, `uye1@ybs.com`).

## Dosyalar

| Dosya | Görevi |
|-------|--------|
| `baglan.php` | Veritabanı bağlantısı, oturum, CSRF koruması ve yardımcı fonksiyonlar (her sayfa bunu yükler) |
| `header.php`, `footer.php`, `stil.css` | Ortak sayfa üst/alt kısmı ve tasarım |
| `index.php` | Ana sayfa |
| `kayit.php`, `giris.php`, `cikis.php` | Kayıt, giriş, çıkış |
| `profil.php` | Kullanıcının kendi bilgilerini ve şifresini değiştirmesi |
| `admin.php` | Kullanıcı listesi ve arama (sadece admin) |
| `kullanici_duzenle.php`, `kullanici_sil.php` | Admin için kullanıcı düzenleme ve silme |
| `test.php` | Veritabanı bağlantı testi (sadece localhost'tan açılır) |
| `veritabani.sql` | Veritabanı kurulum betiği |

## Güvenlik önlemleri

- Şifreler `password_hash` ile saklanır, `password_verify` ile kontrol edilir.
- Tüm sorgular hazırlanmış ifade (prepared statement) kullanır; SQL enjeksiyonuna kapalıdır.
- Ekrana basılan her veri `e()` fonksiyonuyla kaçışlanır (XSS koruması).
- Tüm formlar CSRF anahtarı taşır; anahtarsız POST istekleri `baglan.php` içinde otomatik reddedilir.
- Oturum çerezi `HttpOnly` ve `SameSite=Lax`; girişte ve çıkışta oturum kimliği yenilenir.
- Kullanıcının adı ve rolü her istekte veritabanından tazelenir: admin bir rolü değiştirirse ya da hesabı silerse, değişiklik o kişinin açık oturumunda hemen geçerli olur.
- Admin kendi hesabını silemez ve kendi admin yetkisini kaldıramaz.

## Yayına almadan önce

- `test.php` dosyasını silin.
- `baglan.php` içinde `root` yerine şifreli, sadece bu veritabanına yetkili bir MySQL kullanıcısı kullanın.
- Deneme hesaplarını silin ya da şifrelerini değiştirin.
