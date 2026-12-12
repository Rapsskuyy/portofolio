<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') | @yield('title')</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #09090b;
            color: #fafafa;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .err-card {
            width: 100%;
            max-width: 460px;
            background: #0f0f12;
            border: 1px solid #27272a;
            border-radius: 16px;
            padding: 36px 28px;
            text-align: center;
        }
        .err-code {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(79, 70, 229, 0.14);
            border: 1px solid rgba(99, 102, 241, 0.35);
            color: #a5b4fc;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
        }
        h1 {
            margin: 0 0 10px;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
        }
        p {
            margin: 0 0 24px;
            color: #a1a1aa;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 22px;
            background: #4f46e5;
            border: 1px solid #6366f1;
            border-radius: 8px;
            color: #fafafa;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .err-btn:hover { background: #4338ca; }
    </style>
</head>
<body>
    <main class="err-card">
        <span class="err-code">HTTP @yield('code')</span>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <a href="/" class="err-btn">Kembali ke Beranda</a>
    </main>
</body>
</html>
