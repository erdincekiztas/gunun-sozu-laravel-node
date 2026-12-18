<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Günün Sözü</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Georgia, 'Times New Roman', serif;
            background: linear-gradient(135deg, #1e3a5f, #3b6ea5);
            color: #1f2937;
        }
        .card {
            background: #ffffff;
            max-width: 560px;
            width: 90%;
            padding: 40px 32px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            text-align: center;
        }
        h1 { margin: 0 0 24px; font-size: 1rem; letter-spacing: 3px; text-transform: uppercase; color: #6b7280; }
        #text { font-size: 1.6rem; line-height: 1.5; margin: 0 0 16px; }
        #author { font-style: italic; color: #4b5563; margin: 0 0 32px; }
        button {
            background: #1e3a5f;
            color: #ffffff;
            border: 0;
            padding: 12px 28px;
            font-size: 1rem;
            border-radius: 999px;
            cursor: pointer;
        }
        button:hover { background: #3b6ea5; }
        button:disabled { opacity: 0.6; cursor: wait; }
        .api-link { display: block; margin-top: 24px; font-size: 0.85rem; font-family: sans-serif; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Günün Sözü</h1>
        <p id="text">“{{ $quote['text'] }}”</p>
        <p id="author">— {{ $quote['author'] }}</p>
        <button id="new-quote" type="button">Yeni söz</button>
        <a class="api-link" href="/api/quote">API: /api/quote</a>
    </main>

    <script>
        const button = document.getElementById('new-quote');
        const textEl = document.getElementById('text');
        const authorEl = document.getElementById('author');

        button.addEventListener('click', async () => {
            button.disabled = true;
            try {
                const response = await fetch('/api/quote');
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const data = await response.json();
                textEl.textContent = '“' + data.text + '”';
                authorEl.textContent = '— ' + data.author;
            } catch (error) {
                textEl.textContent = 'Söz alınamadı, tekrar dene.';
                authorEl.textContent = '';
            } finally {
                button.disabled = false;
            }
        });
    </script>
</body>
</html>