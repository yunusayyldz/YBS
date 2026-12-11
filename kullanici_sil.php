<?php
require_once 'baglan.php';
adminKontrol();

// Silme işlemi sadece formdan (POST) yapılır, linke tıklayarak yanlışlıkla silinmesin
if ($_SERVER['REQUEST_METHOD'] !== 'POST') git('admin.php');

$id = (int) ($_POST['id'] ?? 0);

if ($id == $_SESSION['kullanici_id']) {
    mesaj('Kendi hesabınızı silemezsiniz.', 'hata');
} else {
    $sil = $db->prepare('DELETE FROM kullanicilar WHERE id = ?');
    $sil->execute([$id]);

    if ($sil->rowCount() > 0) {
        mesaj('Kullanıcı silindi.');
    } else {
        mesaj('Kullanıcı bulunamadı.', 'hata');
    }
}

git('admin.php');
