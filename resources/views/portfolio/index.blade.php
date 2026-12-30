@php
    $pageLang = isset($initialLang) && in_array($initialLang, ['en', 'id'], true) ? $initialLang : 'en';
@endphp
<!DOCTYPE html>
<html lang="{{ $pageLang }}">
<head>
    @php
        $portfolioCssPath = file_exists(public_path('css/portfolio.min.css')) ? 'css/portfolio.min.css' : 'css/portfolio.css';
        $portfolioJsPath = file_exists(public_path('js/portfolio.min.js')) ? 'js/portfolio.min.js' : 'js/portfolio.js';
        $portfolioCssVersion = substr((string) @md5_file(public_path($portfolioCssPath)), 0, 10) ?: 'dev';
        $portfolioJsVersion = substr((string) @md5_file(public_path($portfolioJsPath)), 0, 10) ?: 'dev';
        $portfolioTranslations = [
            'en' => require resource_path('lang/en/portfolio.php'),
            'id' => require resource_path('lang/id/portfolio.php'),
        ];
        $canonicalBase = rtrim((string) config('public-site.public_url', url('/')), '/');
        $canonicalUrl = $pageLang === 'id' ? $canonicalBase.'/id' : (request()->is('en') ? $canonicalBase.'/en' : $canonicalBase.'/');
        $ogImage = asset('images/og-banner.png');
        $pageTitle = $pageLang === 'id'
            ? 'Raffa Nur Musyaffa - Portofolio & Berkas Beasiswa'
            : 'Raffa Nur Musyaffa - Portfolio & Scholarship Dossier';
        $metaDescription = $pageLang === 'id'
            ? 'Portofolio dan berkas beasiswa Raffa Nur Musyaffa, siswa kelas 12 PPLG SMKN 1 Depok berfokus pada Backend Engineering, sistem Laravel, E-Voting 1.500 pengguna, 2x Absolute Winner OPSM 2026 (Jawa Barat), dan Medali Emas OSBN 2026.'
            : 'Personal portfolio and scholarship dossier of Raffa Nur Musyaffa, Grade 12 PPLG student at SMKN 1 Depok focused on Backend Engineering, Laravel systems, E-Voting for 1,500 users, 2x OPSM 2026 Absolute Winner (West Java), and OSBN 2026 Gold Medal.';
        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => config('profile.name'),
            'url' => $canonicalUrl,
            'image' => $ogImage,
            'email' => 'mailto:'.config('profile.email'),
            'jobTitle' => 'Grade 12 Software Engineering Student & Backend Developer',
            'alumniOf' => [
                '@type' => 'EducationalOrganization',
                'name' => 'SMKN 1 Depok',
            ],
            'sameAs' => array_values(array_filter([
                config('profile.github_url'),
                config('profile.linkedin_url'),
                config('profile.instagram_url'),
            ])),
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title data-i18n="meta.title">{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="author" content="{{ config('profile.name') }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0f172a">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $canonicalBase }}/en">
    <link rel="alternate" hreflang="id" href="{{ $canonicalBase }}/id">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalBase }}/">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $pageLang === 'id' ? 'id_ID' : 'en_US' }}">
    <meta property="og:site_name" content="{{ config('profile.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <!-- Keep the hero image discoverable early; Bootstrap and font styles load after first paint. -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="{{ asset('images/profile/profilrappa_original_raw.webp') }}" fetchpriority="high">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" media="print" onload="this.onload=null;this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" media="print" onload="this.onload=null;this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
    <link rel="stylesheet" href="{{ asset($portfolioCssPath) }}?v={{ $portfolioCssVersion }}">
</head>

<body>
    @include('portfolio.sections.nav')

    <main class="main-content">
        @include('portfolio.sections.hero')
        @include('portfolio.sections.about-education')
        @include('portfolio.sections.skills-experience')
        @include('portfolio.sections.projects')
        @include('portfolio.sections.project-modals')
        @include('portfolio.sections.achievements')
        @include('portfolio.sections.gallery')
        @include('portfolio.sections.footer')

    <script>
        window.portfolioTranslations = @json($portfolioTranslations);
        window.portfolioInitialLang = @json($pageLang);
    </script>
    <script src="{{ asset($portfolioJsPath) }}?v={{ $portfolioJsVersion }}" defer></script>

    @if(session('success') || (isset($errors) && $errors->any()))
    @php
        $toastIsError = isset($errors) && $errors->any();
        $toastMessage = $toastIsError ? $errors->first() : session('success');
    @endphp
    <div id="portfolioFlashToast"
         role="{{ $toastIsError ? 'alert' : 'status' }}"
         style="position:fixed;top:20px;right:20px;z-index:10050;max-width:360px;padding:12px 16px;border-radius:10px;background:#1e293b;color:#fafafa;border:1px solid {{ $toastIsError ? 'rgba(239,68,68,0.5)' : 'rgba(99,102,241,0.5)' }};display:flex;align-items:center;gap:12px;box-shadow:0 12px 30px rgba(0,0,0,0.45);font-size:14px;">
        <span>{{ $toastMessage }}</span>
        <button type="button" aria-label="Close notification" onclick="this.parentElement.remove()" style="background:transparent;border:0;color:#a1a1aa;cursor:pointer;font-size:16px;line-height:1;padding:4px;">&times;</button>
    </div>
    <script>
        window.setTimeout(() => {
            const toast = document.getElementById('portfolioFlashToast');
            if (toast) toast.remove();
        }, 4500);
    </script>
    @endif
</body>
</html>
