# Günün Sözü

Laravel ile geliştirilmiş basit bir web sitesi ve REST API. Ana sayfa rastgele bir söz gösterir, "Yeni söz" butonu sözü sayfayı yenilemeden API'den çeker.

Bulut Teknolojileri Eğitimi - Ödev 03 (GCP, Laravel, Cloudflare Workers)

## Monolit Mimari (bu dal: `main`)

Tek Laravel projesi hem HTML'i (Blade, SSR) hem JSON API'yi sunar.

| Rota | Açıklama |
|---|---|
| `GET /` | Ana sayfa (Blade görünümü) |
| `GET /api/quote` | Rastgele söz, JSON döner |

### Yerelde çalıştırma

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

## Ayrık Mimari (API + Bağımsız Frontend)

Öğrenme egzersizi olarak ödev sonrası `ayrik-mimari` dalında hazırlanacak.