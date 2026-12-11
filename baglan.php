<?php
// =====================================================
//  VERİTABANI BAĞLANTISI (PDO) + OTURUM + YARDIMCI FONKSİYONLAR
//  Her sayfanın en üstünde:  require_once 'baglan.php';
// =====================================================

// Oturumu (session) başlat: giriş yapan kullanıcıyı hatırlamak için
if (session_status() === PHP_SESSION_NONE) {
    // Oturum çerezi JavaScript ile okunamasın (httponly) ve başka sitelerden gelen
    // form isteklerine eklenmesin (samesite)
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$host  = 'localhost';
$dbadi = 'ybs_db';
$kadi  = 'root';   // XAMPP varsayılan kullanıcı
$sifre = '';       // XAMPP'ta root şifresi varsayılan olarak boş

try {
    $db = new PDO("mysql:host=$host;dbname=$dbadi;charset=utf8mb4", $kadi, $sifre);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);           // hata olursa göster
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);      // sonuçlar dizi olarak gelsin
} catch (PDOException $e) {
    die('Veritabanı bağlantı hatası: ' . $e->getMessage());
}

// ---------- Oturumdaki bilgileri her istekte veritabanından tazele ----------
// Admin birinin rolünü değiştirirse ya da hesabını silerse, o kişi tekrar giriş
// yapmadan da değişiklik hemen geçerli olsun.
if (isset($_SESSION['kullanici_id'])) {
    $sorgu = $db->prepare('SELECT ad_soyad, rol FROM kullanicilar WHERE id = ?');
    $sorgu->execute([$_SESSION['kullanici_id']]);
    $guncel = $sorgu->fetch();

    if ($guncel) {
        $_SESSION['ad_soyad'] = $guncel['ad_soyad'];
        $_SESSION['rol']      = $guncel['rol'];
    } else {
        // Hesap silinmiş: oturumu kapat
        $_SESSION = [];
        session_regenerate_id(true);
        mesaj('Hesabınız bulunamadı, oturumunuz kapatıldı.', 'hata');
    }
}

// ---------- Yardımcı fonksiyonlar ----------

// Ekrana yazdırırken HTML/JS saldırılarını (XSS) engeller
function e($metin)
{
    return htmlspecialchars($metin ?? '', ENT_QUOTES, 'UTF-8');
}

// Bir sonraki sayfada bir kez gösterilecek mesaj (tur: 'basari' veya 'hata')
function mesaj($metin, $tur = 'basari')
{
    $_SESSION['mesaj'] = ['metin' => $metin, 'tur' => $tur];
}

// Başka sayfaya yönlendir
function git($sayfa)
{
    header("Location: $sayfa");
    exit;
}

// Giriş yapılmamışsa giriş sayfasına at
function girisKontrol()
{
    if (!isset($_SESSION['kullanici_id'])) {
        mesaj('Bu sayfayı görmek için giriş yapmalısınız.', 'hata');
        git('giris.php');
    }
}

// Admin değilse ana sayfaya at (rol yukarıda her istekte veritabanından tazelenir)
function adminKontrol()
{
    girisKontrol();
    if (($_SESSION['rol'] ?? '') !== 'admin') {
        mesaj('Bu sayfaya erişim yetkiniz yok.', 'hata');
        git('index.php');
    }
}

// Hata listesini ekrana bas
function hatalariGoster($hatalar)
{
    if (!$hatalar) return;
    echo '<div class="uyari hata"><ul>';
    foreach ($hatalar as $h) echo '<li>' . e($h) . '</li>';
    echo '</ul></div>';
}

// Ad soyad / e-posta / kullanıcı adı biçim kontrolleri (boş alan kontrolü sayfalarda yapılır).
// Sınırlar veritabanındaki sütun uzunluklarıyla aynı.
// Kullanıcı adında "@" olamaz: giriş ekranı "kullanıcı adı VEYA e-posta" kabul ettiği için,
// biri başkasının e-postasını kullanıcı adı olarak alıp o kişinin girişini bozamasın.
function bilgiHatalari($ad_soyad, $email, $kullanici_adi = null)
{
    $hatalar = [];
    // Bozuk karakter kodlamasıyla gelen veri hem uzunluk kontrolünü atlatır hem de
    // veritabanına "????" olarak yazılır; baştan reddet.
    foreach ([$ad_soyad, $email, $kullanici_adi ?? ''] as $alan) {
        if (!mb_check_encoding($alan, 'UTF-8')) {
            return ['Girilen bilgilerde geçersiz karakter var.'];
        }
    }
    if (mb_strlen($ad_soyad) > 100) {
        $hatalar[] = 'Ad soyad en fazla 100 karakter olabilir.';
    }
    if ($kullanici_adi !== null && $kullanici_adi !== '' && !preg_match('/^[a-zA-Z0-9_.]{3,50}$/D', $kullanici_adi)) {
        $hatalar[] = 'Kullanıcı adı 3-50 karakter olmalı ve sadece İngilizce harf, rakam, nokta (.) ve alt çizgi (_) içermeli.';
    }
    if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100)) {
        $hatalar[] = 'Geçerli bir e-posta adresi girin (en fazla 100 karakter).';
    }
    return $hatalar;
}

// ---------- CSRF koruması ----------
// Her forma gizli bir anahtar eklenir; POST isteği bu anahtarı taşımıyorsa reddedilir.
// Böylece başka bir site, giriş yapmış kullanıcı adına form gönderemez (ör. kullanıcı silme).

function csrfToken()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Formların içine yazılacak gizli alan (form etiketinin hemen altına csrfAlani() çıktısı basılır)
function csrfAlani()
{
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

// Tüm POST isteklerini burada otomatik kontrol et (sayfalarda ayrıca çağırmaya gerek yok)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gelen = $_POST['csrf'] ?? '';
    if (!is_string($gelen) || !hash_equals(csrfToken(), $gelen)) {
        mesaj('Güvenlik doğrulaması başarısız oldu (sayfa uzun süre açık kalmış olabilir). Lütfen tekrar deneyin.', 'hata');
        $geri = basename($_SERVER['SCRIPT_NAME']);
        if (!empty($_SERVER['QUERY_STRING'])) $geri .= '?' . $_SERVER['QUERY_STRING'];
        git($geri);
    }
}
