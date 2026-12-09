# Design Pattern Ödevi - Laravel Sipariş Uygulaması

Bu projede dört tasarım deseni tek bir sipariş akışı içinde uygulanmıştır:

| Desen | Nerede | Çözdüğü problem |
|---|---|---|
| Strategy | `app/Services/Payment/*` | Birden fazla ödeme yönteminin if/else olmadan yönetilmesi |
| Factory | `app/Services/Notification/NotificationFactory.php` | Farklı bildirim nesnelerinin tek noktadan üretilmesi |
| Observer | `app/Observers/OrderObserver.php` | Sipariş oluşunca bildirimin otomatik gönderilmesi |
| Repository | `app/Repositories/*` | Veritabanı erişiminin iş mantığından ayrılması |

Karşılaştırma için pattern kullanılmayan sürüm:
`app/Http/Controllers/Karsilastirma/OrderControllerWithoutPattern.php`

## Gereksinimler
- PHP 8.2 veya üzeri
- Composer
- Laravel 11 veya 12 (SQLite varsayılan olarak gelir, ek veritabanı kurulumu gerekmez)

## Kurulum ve Çalıştırma

```bash
# 1) Yeni bir Laravel projesi oluşturun
composer create-project laravel/laravel siparis-uygulamasi
cd siparis-uygulamasi

# 2) Bu depodaki dosyaları aynı klasör yolları ile projeye kopyalayın
#    (app/, database/, resources/, routes/ klasörleri; mevcut dosyaların üzerine yazın)

# 3) Tabloları oluşturun
php artisan migrate

# 4) Sunucuyu başlatın
php artisan serve
```

Tarayıcıdan `http://127.0.0.1:8000/orders` adresini açın.

Bildirimler gerçek e-posta/SMS göndermez; `storage/logs/laravel.log` dosyasına yazılır.
Sipariş verdikten sonra bu dosyada `[E-POSTA]`, `[SMS]` veya `[PUSH]` satırlarını görebilirsiniz.

## Notlar
- Projede şifre, API anahtarı veya kişisel veri bulunmaz. `.env` dosyası paylaşılmamalıdır.
