<?php
require_once 'baglan.php';
adminKontrol();   // sadece admin görebilir

// Arama (isteğe bağlı)
$ara = trim($_GET['ara'] ?? '');

if ($ara !== '') {
    $sorgu = $db->prepare('SELECT * FROM kullanicilar
                           WHERE ad_soyad LIKE ? OR kullanici_adi LIKE ? OR email LIKE ?
                           ORDER BY id DESC');
    $sorgu->execute(["%$ara%", "%$ara%", "%$ara%"]);
} else {
    $sorgu = $db->query('SELECT * FROM kullanicilar ORDER BY id DESC');
}
$kullanicilar = $sorgu->fetchAll();

$baslik = 'Yönetim Paneli';
require 'header.php';
?>

<h2>Kullanıcı Yönetimi</h2>

<form method="get" style="display:flex; gap:10px;">
    <input type="text" name="ara" value="<?= e($ara) ?>" placeholder="Ad, kullanıcı adı veya e-posta ara...">
    <button type="submit" class="buton kucuk">Ara</button>
    <?php if ($ara !== ''): ?><a href="admin.php" class="buton kucuk gri">Temizle</a><?php endif; ?>
</form>

<p>Toplam <strong><?= count($kullanicilar) ?></strong> kullanıcı</p>

<table>
    <tr>
        <th>ID</th>
        <th>Ad Soyad</th>
        <th>Kullanıcı Adı</th>
        <th>E-posta</th>
        <th>Rol</th>
        <th>Kayıt Tarihi</th>
        <th>İşlem</th>
    </tr>
    <?php foreach ($kullanicilar as $k): ?>
    <tr>
        <td><?= $k['id'] ?></td>
        <td><?= e($k['ad_soyad']) ?></td>
        <td><?= e($k['kullanici_adi']) ?></td>
        <td><?= e($k['email']) ?></td>
        <td><span class="etiket <?= e($k['rol']) ?>"><?= e($k['rol']) ?></span></td>
        <td><?= date('d.m.Y H:i', strtotime($k['kayit_tarihi'])) ?></td>
        <td>
            <a href="kullanici_duzenle.php?id=<?= $k['id'] ?>" class="buton kucuk">Düzenle</a>
            <?php if ($k['id'] != $_SESSION['kullanici_id']): // kendini silemesin ?>
                <form method="post" action="kullanici_sil.php" onsubmit="return confirm('Bu kullanıcı silinsin mi?');">
                    <?= csrfAlani() ?>
                    <input type="hidden" name="id" value="<?= $k['id'] ?>">
                    <button type="submit" class="buton kucuk kirmizi">Sil</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require 'footer.php'; ?>
