const quotes = [
  { text: 'Bin millik yolculuk tek bir adımla başlar.', author: 'Lao Tzu' },
  { text: 'Hayal gücü bilgiden daha önemlidir.', author: 'Albert Einstein' },
  { text: 'Yaratılanı severiz Yaratandan ötürü.', author: 'Yunus Emre' },
  { text: 'Hayatta en hakiki mürşit ilimdir.', author: 'Mustafa Kemal Atatürk' },
  { text: 'Dün dünde kaldı cancağızım, bugün yeni şeyler söylemek lazım.', author: 'Mevlana' },
];

function randomQuote() {
  return quotes[Math.floor(Math.random() * quotes.length)];
}

export default {
  async fetch(request) {
    const url = new URL(request.url);

    if (url.pathname === '/api/quote') {
      if (request.method !== 'GET' && request.method !== 'HEAD') {
        return new Response('Method Not Allowed', { status: 405, headers: { Allow: 'GET, HEAD' } });
      }
      return Response.json(randomQuote(), {
        headers: { 'Cache-Control': 'no-store' },
      });
    }

    return new Response('Not Found', { status: 404 });
  },
};