<?php
require_once 'baglan.php';
$baslik = 'Ana Sayfa';
require 'header.php';
?>

<?php if (isset($_SESSION['kullanici_id'])): ?>
    <h1>Hoş geldin, <?= e($_SESSION['ad_soyad']) ?> 👋</h1>
    <p>Başarıyla giriş yaptın. Rolün: <span class="etiket <?= e($_SESSION['rol']) ?>"><?= e($_SESSION['rol']) ?></span></p>

    <a href="profil.php" class="buton">Profilimi Düzenle</a>
    <?php if ($_SESSION['rol'] === 'admin'): ?>
        <a href="admin.php" class="buton gri">Yönetim Paneli</a>
    <?php endif; ?>
<?php else: ?>
    <h1>YBS Projesine Hoş Geldiniz</h1>
    <p>Devam etmek için giriş yapın veya yeni bir hesap oluşturun.</p>

    <a href="giris.php" class="buton">Giriş Yap</a>
    <a href="kayit.php" class="buton gri">Kayıt Ol</a>
<?php endif; ?>

<?php require 'footer.php'; ?>
