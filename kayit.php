<?php
require_once 'baglan.php';

// Zaten giriş yapmışsa kayıt sayfasına gerek yok
if (isset($_SESSION['kullanici_id'])) git('index.php');

$hatalar = [];
$ad_soyad = $kullanici_adi = $email = '';

// Form gönderildiyse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad      = trim($_POST['ad_soyad'] ?? '');
    $kullanici_adi = trim($_POST['kullanici_adi'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $sifre         = $_POST['sifre'] ?? '';
    $sifre_tekrar  = $_POST['sifre_tekrar'] ?? '';

    // 1) Doğrulamalar
    if ($ad_soyad === '' || $kullanici_adi === '' || $email === '' || $sifre === '') {
        $hatalar[] = 'Lütfen tüm alanları doldurun.';
    }
    $hatalar = array_merge($hatalar, bilgiHatalari($ad_soyad, $email, $kullanici_adi));
    if ($sifre !== '' && strlen($sifre) < 6) {
        $hatalar[] = 'Şifre en az 6 karakter olmalı.';
    }
    if ($sifre !== $sifre_tekrar) {
        $hatalar[] = 'Şifreler birbiriyle uyuşmuyor.';
    }

    // 2) Aynı kullanıcı adı / e-posta var mı?
    if (!$hatalar) {
        $sorgu = $db->prepare('SELECT COUNT(*) FROM kullanicilar WHERE kullanici_adi = ? OR email = ?');
        $sorgu->execute([$kullanici_adi, $email]);
        if ($sorgu->fetchColumn() > 0) {
            $hatalar[] = 'Bu kullanıcı adı veya e-posta zaten kayıtlı.';
        }
    }

    // 3) Hata yoksa kaydet (şifre hash'lenerek)
    if (!$hatalar) {
        $ekle = $db->prepare('INSERT INTO kullanicilar (ad_soyad, kullanici_adi, email, sifre) VALUES (?, ?, ?, ?)');
        $ekle->execute([$ad_soyad, $kullanici_adi, $email, password_hash($sifre, PASSWORD_DEFAULT)]);

        mesaj('Kayıt başarılı! Şimdi giriş yapabilirsiniz.');
        git('giris.php');
    }
}

$baslik = 'Kayıt Ol';
$dar = true;   // dar kutu görünümü
require 'header.php';
?>

    <h2>Kayıt Ol</h2>
    <?php hatalariGoster($hatalar); ?>

    <form method="post">
        <?= csrfAlani() ?>
        <label>Ad Soyad</label>
        <input type="text" name="ad_soyad" value="<?= e($ad_soyad) ?>" maxlength="100" required>

        <label>Kullanıcı Adı</label>
        <input type="text" name="kullanici_adi" value="<?= e($kullanici_adi) ?>" minlength="3" maxlength="50" pattern="[a-zA-Z0-9_.]+" required>
        <small>3-50 karakter; harf, rakam, nokta ve alt çizgi</small>

        <label>E-posta</label>
        <input type="email" name="email" value="<?= e($email) ?>" maxlength="100" required>

        <label>Şifre</label>
        <input type="password" name="sifre" required>
        <small>En az 6 karakter</small>

        <label>Şifre (Tekrar)</label>
        <input type="password" name="sifre_tekrar" required>

        <button type="submit" class="buton">Kayıt Ol</button>
    </form>

    <p>Zaten hesabın var mı? <a href="giris.php">Giriş yap</a></p>

<?php require 'footer.php'; ?>
