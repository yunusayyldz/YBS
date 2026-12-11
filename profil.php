<?php
require_once 'baglan.php';
girisKontrol();   // giriş yapmayan göremez

$id = $_SESSION['kullanici_id'];
$hatalar = [];

// Mevcut bilgileri çek
$sorgu = $db->prepare('SELECT * FROM kullanicilar WHERE id = ?');
$sorgu->execute([$id]);
$kullanici = $sorgu->fetch();

if (!$kullanici) {          // hesap silinmişse oturumu kapat
    git('cikis.php');
}

$ad_soyad = $kullanici['ad_soyad'];
$email    = $kullanici['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad    = trim($_POST['ad_soyad'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $mevcut      = $_POST['mevcut_sifre'] ?? '';
    $yeni        = $_POST['yeni_sifre'] ?? '';
    $yeni_tekrar = $_POST['yeni_sifre_tekrar'] ?? '';

    if ($ad_soyad === '' || $email === '') {
        $hatalar[] = 'Ad soyad ve e-posta boş bırakılamaz.';
    }
    $hatalar = array_merge($hatalar, bilgiHatalari($ad_soyad, $email));

    // E-posta başka birinde var mı? (kendisi hariç)
    $sorgu = $db->prepare('SELECT COUNT(*) FROM kullanicilar WHERE email = ? AND id != ?');
    $sorgu->execute([$email, $id]);
    if ($sorgu->fetchColumn() > 0) {
        $hatalar[] = 'Bu e-posta başka bir kullanıcıya ait.';
    }

    // Şifre değiştirilmek isteniyorsa
    if ($yeni !== '') {
        if (!password_verify($mevcut, $kullanici['sifre'])) $hatalar[] = 'Mevcut şifreniz hatalı.';
        if (strlen($yeni) < 6)                               $hatalar[] = 'Yeni şifre en az 6 karakter olmalı.';
        if ($yeni !== $yeni_tekrar)                          $hatalar[] = 'Yeni şifreler uyuşmuyor.';
    }

    if (!$hatalar) {
        if ($yeni !== '') {
            $guncelle = $db->prepare('UPDATE kullanicilar SET ad_soyad = ?, email = ?, sifre = ? WHERE id = ?');
            $guncelle->execute([$ad_soyad, $email, password_hash($yeni, PASSWORD_DEFAULT), $id]);
        } else {
            $guncelle = $db->prepare('UPDATE kullanicilar SET ad_soyad = ?, email = ? WHERE id = ?');
            $guncelle->execute([$ad_soyad, $email, $id]);
        }

        $_SESSION['ad_soyad'] = $ad_soyad;   // menüdeki isim de güncellensin
        mesaj('Profiliniz güncellendi.');
        git('profil.php');
    }
}

$baslik = 'Profilim';
$dar = true;
require 'header.php';
?>

<h2>Profilim</h2>
<p>Kullanıcı adı: <strong><?= e($kullanici['kullanici_adi']) ?></strong><br>
   Kayıt tarihi: <?= date('d.m.Y H:i', strtotime($kullanici['kayit_tarihi'])) ?></p>

<?php hatalariGoster($hatalar); ?>

<form method="post">
    <?= csrfAlani() ?>
    <label>Ad Soyad</label>
    <input type="text" name="ad_soyad" value="<?= e($ad_soyad) ?>" maxlength="100" required>

    <label>E-posta</label>
    <input type="email" name="email" value="<?= e($email) ?>" maxlength="100" required>

    <h3>Şifre Değiştir</h3>
    <small>Değiştirmek istemiyorsan boş bırak.</small>

    <label>Mevcut Şifre</label>
    <input type="password" name="mevcut_sifre">

    <label>Yeni Şifre</label>
    <input type="password" name="yeni_sifre">

    <label>Yeni Şifre (Tekrar)</label>
    <input type="password" name="yeni_sifre_tekrar">

    <button type="submit" class="buton">Kaydet</button>
</form>

<?php require 'footer.php'; ?>
