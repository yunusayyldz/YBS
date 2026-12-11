<?php
// Bağlantı ve tablo doğru kurulmuş mu kontrol sayfası
// Tüm kullanıcıların e-postalarını listelediği için sadece bu bilgisayardan açılabilir
// (XAMPP aynı ağdaki diğer cihazlara da açıktır). Projeyi yayına alırken bu dosyayı silin.
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Bu sayfaya sadece sunucunun kendisinden (localhost) erişilebilir.');
}

require 'baglan.php';

$kullanicilar = $db->query('SELECT id, ad_soyad, kullanici_adi, email, rol, kayit_tarihi FROM kullanicilar')->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Veritabanı Testi</title>
</head>
<body>
    <h2>Bağlantı başarılı ✔</h2>
    <p>Toplam kullanıcı: <?= count($kullanicilar) ?></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th><th>Ad Soyad</th><th>Kullanıcı Adı</th><th>E-posta</th><th>Rol</th><th>Kayıt Tarihi</th>
        </tr>
        <?php foreach ($kullanicilar as $k): ?>
        <tr>
            <td><?= $k['id'] ?></td>
            <td><?= htmlspecialchars($k['ad_soyad']) ?></td>
            <td><?= htmlspecialchars($k['kullanici_adi']) ?></td>
            <td><?= htmlspecialchars($k['email']) ?></td>
            <td><?= $k['rol'] ?></td>
            <td><?= $k['kayit_tarihi'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
