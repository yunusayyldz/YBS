-- =====================================================
--  VERİTABANI ve KULLANICI TABLOSU
--  phpMyAdmin > "İçe aktar" (Import) sekmesinden bu dosyayı seçip çalıştır
--  veya "SQL" sekmesine içeriği yapıştırıp "Git" de.
-- =====================================================

-- 1) Veritabanını oluştur (Türkçe karakter sorunu olmasın diye utf8mb4)
CREATE DATABASE IF NOT EXISTS ybs_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_turkish_ci;

-- 2) Bundan sonraki komutlar bu veritabanında çalışsın
USE ybs_db;

-- 3) Kullanıcılar tablosu
CREATE TABLE IF NOT EXISTS kullanicilar (
    id            INT AUTO_INCREMENT PRIMARY KEY,          -- her kullanıcıya otomatik artan numara
    ad_soyad      VARCHAR(100) NOT NULL,                   -- ad soyad
    kullanici_adi VARCHAR(50)  NOT NULL UNIQUE,            -- aynı kullanıcı adı iki kez olamaz
    email         VARCHAR(100) NOT NULL UNIQUE,            -- aynı e-posta iki kez olamaz
    sifre         VARCHAR(255) NOT NULL,                   -- şifre ŞİFRELENMİŞ (hash) olarak saklanır
    rol           ENUM('admin', 'uye') NOT NULL DEFAULT 'uye',   -- yetki
    kayit_tarihi  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP    -- kayıt anı otomatik yazılır
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- 4) Deneme kullanıcıları (ikisinin de şifresi: 123456)
--    Şifreler PHP'deki password_hash('123456', PASSWORD_DEFAULT) ile üretildi.
INSERT IGNORE INTO kullanicilar (ad_soyad, kullanici_adi, email, sifre, rol) VALUES
('Yönetici Hesap', 'admin', 'admin@ybs.com', '$2y$10$G0CNUhVOoWk7BZWaYGMxMOUfSb7rENn27KvpyGzrMdTMMB/AGf0Q2', 'admin'),
('Deneme Üye',     'uye1',  'uye1@ybs.com',  '$2y$10$G0CNUhVOoWk7BZWaYGMxMOUfSb7rENn27KvpyGzrMdTMMB/AGf0Q2', 'uye');
