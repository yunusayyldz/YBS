<?php
require_once 'baglan.php';
adminKontrol();

$id = (int) ($_GET['id'] ?? 0);

// Düzenlenecek kullanıcıyı bul
$sorgu = $db->prepare('SELECT * FROM kullanicilar WHERE id = ?');
$sorgu->execute([$id]);
$kullanici = $sorgu->fetch();

if (!$kullanici) {
    mesaj('Kullanıcı bulunamadı.', 'hata');
    git('admin.php');
}

$hatalar = [];
$ad_soyad      = $kullanici['ad_soyad'];
$kullanici_adi = $kullanici['kullanici_adi'];
$email         = $kullanici['email'];
$rol           = $kullanici['rol'];
$kendisi       = ($id == $_SESSION['kullanici_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad      = trim($_POST['ad_soyad'] ?? '');
    $kullanici_adi = trim($_POST['kullanici_adi'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $rol           = ($_POST['rol'] ?? 'uye') === 'admin' ? 'admin' : 'uye';
    $yeni_sifre    = $_POST['yeni_sifre'] ?? '';

    if ($kendisi) $rol = 'admin';   // admin kendi yetkisini yanlışlıkla kaldıramasın

    if ($ad_soyad === '' || $kullanici_adi === '' || $email === '') {
        $hatalar[] = 'Ad soyad, kullanıcı adı ve e-posta boş bırakılamaz.';
    }
    $hatalar = array_merge($hatalar, bilgiHatalari($ad_soyad, $email, $kullanici_adi));
    if ($yeni_sifre !== '' && strlen($yeni_sifre) < 6) {
        $hatalar[] = 'Yeni şifre en az 6 karakter olmalı.';
    }

    // Kullanıcı adı / e-posta başkasında var mı?
    $sorgu = $db->prepare('SELECT COUNT(*) FROM kullanicilar WHERE (kullanici_adi = ? OR email = ?) AND id != ?');
    $sorgu->execute([$kullanici_adi, $email, $id]);
    if ($sorgu->fetchColumn() > 0) {
        $hatalar[] = 'Bu kullanıcı adı veya e-posta başka bir kullanıcıya ait.';
    }

    if (!$hatalar) {
        $guncelle = $db->prepare('UPDATE kullanicilar SET ad_soyad = ?, kullanici_adi = ?, email = ?, rol = ? WHERE id = ?');
        $guncelle->execute([$ad_soyad, $kullanici_adi, $email, $rol, $id]);

        if ($yeni_sifre !== '') {
            $sifreGuncelle = $db->prepare('UPDATE kullanicilar SET sifre = ? WHERE id = ?');
            $sifreGuncelle->execute([password_hash($yeni_sifre, PASSWORD_DEFAULT), $id]);
        }

        if ($kendisi) $_SESSION['ad_soyad'] = $ad_soyad;

        mesaj('Kullanıcı güncellendi.');
        git('admin.php');
    }
}

$baslik = 'Kullanıcı Düzenle';
$dar = true;
require 'header.php';
?>

<h2>Kullanıcı Düzenle (#<?= $id ?>)</h2>
<?php hatalariGoster($hatalar); ?>

<form method="post">
    <?= csrfAlani() ?>
    <label>Ad Soyad</label>
    <input type="text" name="ad_soyad" value="<?= e($ad_soyad) ?>" maxlength="100" required>

    <label>Kullanıcı Adı</label>
    <input type="text" name="kullanici_adi" value="<?= e($kullanici_adi) ?>" minlength="3" maxlength="50" pattern="[a-zA-Z0-9_.]+" required>

    <label>E-posta</label>
    <input type="email" name="email" value="<?= e($email) ?>" maxlength="100" required>

    <label>Rol</label>
    <select name="rol" <?= $kendisi ? 'disabled' : '' ?>>
        <option value="uye"   <?= $rol === 'uye'   ? 'selected' : '' ?>>Üye</option>
        <option value="admin" <?= $rol === 'admin' ? 'selected' : '' ?>>Admin</option>
    </select>
    <?php if ($kendisi): ?><small>Kendi rolünü değiştiremezsin.</small><?php endif; ?>

    <label>Yeni Şifre</label>
    <input type="password" name="yeni_sifre">
    <small>Değiştirmek istemiyorsan boş bırak.</small>

    <br>
    <button type="submit" class="buton">Kaydet</button>
    <a href="admin.php" class="buton gri">Vazgeç</a>
</form>

<?php require 'footer.php'; ?>
