# Sipariş Takip Sistemi

Bu proje, kafe ve restoranlar için geliştirilmiş, PHP ve MySQL tabanlı modern bir Sipariş Takip Sistemidir.

## Kurulum

1. XAMPP veya benzeri bir lokal sunucu ortamınızda olduğundan emin olun.
2. `database.sql` dosyasını phpMyAdmin veya başka bir MySQL istemcisi üzerinden içe aktararak `satis_takip` veritabanını ve gerekli tabloları oluşturun.
3. Proje klasörünü lokal sunucu dizininize (`htdocs` veya `www`) yerleştirin (şu an `satış takip` klasöründe bulunuyor).
4. `config.php` içerisinden veritabanı bilgilerinizi (kullanıcı adı, şifre) sisteminize göre güncelleyin.
5. Tarayıcınızdan `http://localhost/satış takip/` adresine giderek sistemi başlatın. (Klasör adındaki boşluk nedeniyle URL `http://localhost/sat%C4%B1%C5%9F%20takip/` şeklinde olabilir).

## Varsayılan Giriş Bilgileri

**Admin Hesabı:**
- Kullanıcı Adı: `admin`
- Şifre: `password123`

**Kasiyer Hesabı:**
- Kullanıcı Adı: `kasiyer1`
- Şifre: `password123`

## Özellikler
- **Rol Tabanlı Yönetim:** Admin ve Kasiyer yetkilendirmesi.
- **Sipariş Yönetimi:** Paket servis ve Gel-al sipariş oluşturma, durum güncelleme.
- **Müşteri ve Kurye Yönetimi:** Kayıt oluşturma ve sipariş atama.
- **Modern Arayüz:** Vanilla CSS ile yazılmış, premium dark-mode arayüz.
- **AJAX Desteği:** Sayfa yenilenmeden hızlı işlemler.
