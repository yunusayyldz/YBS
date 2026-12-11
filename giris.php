<?php
require_once 'baglan.php';

if (isset($_SESSION['kullanici_id'])) git('index.php');

$hatalar = [];
$giris = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $giris = trim($_POST['giris'] ?? '');   // kullanıcı adı VEYA e-posta
    $sifre = $_POST['sifre'] ?? '';

    if ($giris === '' || $sifre === '') {
        $hatalar[] = 'Kullanıcı adı ve şifre boş bırakılamaz.';
    } else {
        // Kullanıcıyı bul
        $sorgu = $db->prepare('SELECT * FROM kullanicilar WHERE kullanici_adi = ? OR email = ?');
        $sorgu->execute([$giris, $giris]);
        $kullanici = $sorgu->fetch();

        // Şifreyi hash ile karşılaştır
        if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
            session_regenerate_id(true);   // güvenlik: oturum kimliğini yenile

            // Kullanıcı bilgilerini oturuma kaydet
            $_SESSION['kullanici_id'] = $kullanici['id'];
            $_SESSION['ad_soyad']     = $kullanici['ad_soyad'];
            $_SESSION['rol']          = $kullanici['rol'];

            mesaj('Giriş başarılı.');
            git('index.php');
        } else {
            $hatalar[] = 'Kullanıcı adı veya şifre hatalı.';
        }
    }
}

$baslik = 'Giriş Yap';
$dar = true;
require 'header.php';
?>

    <h2>Giriş Yap</h2>
    <?php hatalariGoster($hatalar); ?>

    <form method="post">
        <?= csrfAlani() ?>
        <label>Kullanıcı Adı veya E-posta</label>
        <input type="text" name="giris" value="<?= e($giris) ?>" maxlength="100" required autofocus>

        <label>Şifre</label>
        <input type="password" name="sifre" required>

        <button type="submit" class="buton">Giriş Yap</button>
    </form>

    <p>Hesabın yok mu? <a href="kayit.php">Kayıt ol</a></p>

<?php require 'footer.php'; ?>
