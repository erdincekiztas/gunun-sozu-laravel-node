# Günün Sözü: Cloudflare Workers Sürümü

Laravel monolit projesinin (`main` dalı) Workers uyumlu sürümü. Statik arayüz ve JavaScript ile yeniden yazılmış `/api/quote` uç noktasından oluşur.

Yayın adresi: https://gunun-sozu.ismailerdince.workers.dev

## Laravel'den Workers'a eşleşme

| Laravel (`main`) | Workers (bu dal) |
|---|---|
| `app/Support/Quotes.php` | `src/index.js` içindeki `quotes` dizisi |
| `routes/api.php` | `src/index.js` içindeki `fetch` fonksiyonu |
| `resources/views/home.blade.php` | `public/index.html` |
| Nginx + PHP-FPM | Cloudflare Workers çalışma ortamı |

## Çalıştırma

```bash
npm install
npm run dev      # yerel test: http://localhost:8787
npm run deploy   # Cloudflare'e yayınla (önce: npx wrangler login)
```