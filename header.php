<?php require_once 'baglan.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($baslik ?? 'Ana Sayfa') ?> | YBS</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <nav class="menu">
        <a href="index.php" class="logo">YBS</a>
        <div class="linkler">
            <?php if (isset($_SESSION['kullanici_id'])): ?>
                <a href="profil.php">Profilim</a>
                <?php if ($_SESSION['rol'] === 'admin'): ?>
                    <a href="admin.php">Yönetim Paneli</a>
                <?php endif; ?>
                <a href="cikis.php" class="cikis">Çıkış (<?= e($_SESSION['ad_soyad']) ?>)</a>
            <?php else: ?>
                <a href="giris.php">Giriş Yap</a>
                <a href="kayit.php">Kayıt Ol</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="kutu <?= !empty($dar) ? 'dar' : '' ?>">
        <?php if (isset($_SESSION['mesaj'])): ?>
            <div class="uyari <?= e($_SESSION['mesaj']['tur']) ?>"><?= e($_SESSION['mesaj']['metin']) ?></div>
            <?php unset($_SESSION['mesaj']); ?>
        <?php endif; ?>
