<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $pageTitle = trim($__env->yieldContent('title', 'Raffa Nur Musyaffa - Portfolio'));
        $pageDescription = 'Portfolio of Raffa Nur Musyaffa, Software Engineering student at SMKN 1 Depok focused on backend engineering and systems architecture.';
        $canonicalUrl = rtrim((string) config('public-site.public_url', url('/')), '/').'/'.ltrim(request()->path(), '/');
        $canonicalUrl = rtrim($canonicalUrl, '/');
        $ogImage = asset('images/profile/profilrappa_original_raw.webp');
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="author" content="{{ config('profile.name') }}">
    <meta name="theme-color" content="#09090b">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('profile.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
    @yield('styles')
</head>

<body>
    <header>
        <nav class="nav-bar" aria-label="Navigasi utama">
            <div class="site-container flex items-center justify-between gap-5">
                <a href="{{ route('portfolio.home') }}" class="nav-logo">
                    <img src="{{ asset('favicon.svg') }}" alt="" width="22" height="22" class="rounded-md">
                    <span>rnm.sys</span>
                </a>

                <div class="hidden md:flex items-center">
                    <a href="{{ route('portfolio.home') }}" class="nav-link">Home</a>
                    <a href="{{ route('portfolio.home') }}#projects" class="nav-link">Projects</a>
                    <a href="{{ route('portfolio.home') }}#contact" class="nav-link">Contact</a>
                    <a href="{{ route('portfolio.guestbook') }}" class="nav-link {{ Request::routeIs('portfolio.guestbook') ? 'active' : '' }}" @if(Request::routeIs('portfolio.guestbook')) aria-current="page" @endif>Connect</a>
                </div>

                <a href="{{ asset(config('profile.cv_path')) }}" download class="btn-cv">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>CV.pdf</span>
                </a>
            </div>
        </nav>
    </header>

    <main class="site-main">
        @if(session('success') || session('success_guestbook'))
            <div class="site-container">
                <div class="flash-banner" role="status">{{ session('success') ?? session('success_guestbook') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="site-container">
                <div class="flash-banner flash-banner--error" role="alert">{{ $errors->first() }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('portfolio.components.footer')

    <nav class="mobile-nav flex md:hidden" aria-label="Navigasi mobile">
        <a href="{{ route('portfolio.home') }}" class="mobile-nav-item">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Home</span>
        </a>
        <a href="{{ route('portfolio.home') }}#projects" class="mobile-nav-item">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
            <span>Projects</span>
        </a>
        <a href="{{ route('portfolio.guestbook') }}" class="mobile-nav-item {{ Request::routeIs('portfolio.guestbook') ? 'active' : '' }}">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
            <span>Connect</span>
        </a>
    </nav>

    @yield('scripts')
</body>
</html>
