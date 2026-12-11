<?php
require_once 'baglan.php';

// Oturumdaki tüm bilgileri sil ve oturum kimliğini yenile
// (eski kimlik geçersiz olur; mesajı göstermek için oturumun kendisi açık kalır)
$_SESSION = [];
session_regenerate_id(true);

mesaj('Çıkış yapıldı. Görüşmek üzere!');
git('giris.php');
