    <div class="portfolio-splash" id="portfolioSplash" aria-hidden="true">
        <div class="portfolio-splash__content">
            <span class="portfolio-splash__eyebrow">Hello</span>
            <strong class="portfolio-splash__name">Raffa Nur Musyaffa</strong>
            <button type="button" class="portfolio-splash__skip" id="portfolioSplashSkip"><span data-i18n="meta.skipIntro">Skip intro</span> <span aria-hidden="true">&rarr;</span></button>
        </div>
    </div>

    <header class="desktop-topbar" aria-label="Primary desktop navigation">
        <a href="#home" class="desktop-topbar-brand">Raffa Nur Musyaffa</a>
        <div class="desktop-topbar-links">
            <a href="#projects" data-i18n="nav.projects">Projects</a>
            <a href="#experience" data-i18n="nav.experience">Experience</a>
            <a href="#achievements" data-i18n="nav.achievements">Achievements</a>
            <a href="#about" data-i18n="nav.about">About</a>
            <a href="#contact" data-i18n="nav.contact">Contact</a>
        </div>
        <div class="desktop-topbar-actions">
            <button type="button" class="desktop-topbar-lang" id="topbarLanguageToggle" aria-label="Switch language">ID</button>
            <a href="{{ asset(config('profile.cv_path')) }}" download class="desktop-topbar-cv">CV.pdf</a>
        </div>
    </header>

    <nav class="sidebar-nav" aria-label="Portfolio sections">
        <button type="button" class="logo sidebar-menu-toggle" id="sidebarMenuToggle" title="Open portfolio menu" aria-label="Open portfolio menu" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobileMorePanel">
            <svg class="logo-svg" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Raffa Logo">
                <path d="M6 5H16.5C19.5376 5 22 7.46243 22 10.5C22 13.0978 20.1947 15.2736 17.75 15.8454L22.5 23H17.2L12.8 16H10.5V23H6V5Z" fill="#818cf8"/>
                <path d="M10.5 8.5V12.5H16C17.1046 12.5 18 11.6046 18 10.5C18 9.39543 17.1046 8.5 16 8.5H10.5Z" fill="#0a0f1d"/>
                <circle cx="21.5" cy="5.5" r="2.5" fill="#4f46e5"/>
            </svg>
            <span>
                <i class="fas fa-bars" aria-hidden="true"></i>
                <span data-i18n="meta.menu">Menu</span>
            </span>
        </button>
        <ul class="nav-menu">
            <li><a href="#home" class="nav-dot active" aria-current="location" data-i18n-nav="home"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label">Home</span></a></li>
            <li><a href="#about" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.about">About</span></a></li>
            <li><a href="#education" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.education">Education</span></a></li>
            <li><a href="#skills" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.skills">Skills</span></a></li>
            <li><a href="#experience" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.experience">Experience</span></a></li>
            <li><a href="#projects" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.projects">Projects</span></a></li>
            <li><a href="#achievements" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.achievements">Achievements</span></a></li>
            <li><a href="#gallery" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.gallery">Gallery</span></a></li>
            <li><a href="#contact" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.contact">Contact</span></a></li>
            <li><a href="{{ route('portfolio.guestbook') }}" class="nav-dot"><span class="nav-dot-marker" aria-hidden="true"></span><span class="nav-dot-label" data-i18n="nav.connect">Connect</span></a></li>
        </ul>
        <div class="social-links-sidebar">
            <a href="{{ config('profile.github_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Open Raffa's GitHub profile"><i class="fab fa-github" aria-hidden="true"></i></a>
            <a href="{{ config('profile.linkedin_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Open Raffa's LinkedIn profile"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a>
            <a href="{{ config('profile.instagram_url') }}" target="_blank" rel="noopener noreferrer" aria-label="Open Raffa's Instagram profile"><i class="fab fa-instagram" aria-hidden="true"></i></a>
        </div>
        <button class="language-toggle-btn" id="languageToggle" type="button" aria-label="Switch language" title="Switch language">
            <span id="languageToggleLabel">ID</span>
        </button>
    </nav>

    <nav class="mobile-bottom-nav" aria-label="Primary portfolio navigation">
        <a href="#home" class="mobile-nav-link active"><i class="fas fa-home" aria-hidden="true"></i><span data-i18n="nav.home">Home</span></a>
        <a href="#about" class="mobile-nav-link"><i class="fas fa-user" aria-hidden="true"></i><span data-i18n="nav.about">About</span></a>
        <a href="#experience" class="mobile-nav-link"><i class="fas fa-users" aria-hidden="true"></i><span data-i18n="nav.experience">Experience</span></a>
        <a href="#projects" class="mobile-nav-link"><i class="fas fa-code" aria-hidden="true"></i><span data-i18n="nav.projects">Projects</span></a>
        <a href="#contact" class="mobile-nav-link"><i class="fas fa-envelope" aria-hidden="true"></i><span data-i18n="nav.contact">Contact</span></a>
        <button type="button" class="mobile-nav-more-toggle" id="mobileMoreToggle" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobileMorePanel">
            <i class="fas fa-ellipsis-h" aria-hidden="true"></i><span data-i18n="nav.more">More</span>
        </button>
    </nav>

    <div class="mobile-more-overlay" id="mobileMorePanel" hidden aria-hidden="true">
        <div class="mobile-more-dialog" role="dialog" aria-modal="true" aria-labelledby="mobileMoreTitle">
            <div class="mobile-more-header">
                <div>
                    <span class="mobile-more-kicker" data-i18n="nav.exploreGroup">Explore</span>
                    <h2 id="mobileMoreTitle">Portfolio</h2>
                </div>
                <button type="button" class="mobile-more-close" data-mobile-more-close aria-label="Close navigation menu">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <div class="mobile-more-links">
                <p class="mobile-more-group-label" data-i18n="nav.exploreGroup">Explore</p>
                <a href="#home" class="mobile-more-link"><i class="fas fa-house" aria-hidden="true"></i><span data-i18n="nav.home">Home</span></a>
                <a href="#about" class="mobile-more-link"><i class="fas fa-user" aria-hidden="true"></i><span data-i18n="nav.about">About</span></a>
                <a href="#education" class="mobile-more-link"><i class="fas fa-graduation-cap" aria-hidden="true"></i><span data-i18n="nav.education">Education</span></a>
                <a href="#skills" class="mobile-more-link"><i class="fas fa-chart-bar" aria-hidden="true"></i><span data-i18n="nav.skills">Skills</span></a>
                <p class="mobile-more-group-label" data-i18n="nav.workGroup">Work</p>
                <a href="#experience" class="mobile-more-link"><i class="fas fa-users" aria-hidden="true"></i><span data-i18n="nav.experience">Experience</span></a>
                <a href="#projects" class="mobile-more-link"><i class="fas fa-code" aria-hidden="true"></i><span data-i18n="nav.projects">Projects</span></a>
                <a href="#achievements" class="mobile-more-link"><i class="fas fa-award" aria-hidden="true"></i><span data-i18n="nav.achievements">Achievements</span></a>
                <a href="#gallery" class="mobile-more-link"><i class="fas fa-images" aria-hidden="true"></i><span data-i18n="nav.gallery">Gallery</span></a>
                <a href="{{ route('portfolio.guestbook') }}" class="mobile-more-link"><i class="fas fa-comments" aria-hidden="true"></i><span data-i18n="nav.connect">Connect</span></a>
                <button type="button" class="mobile-language-toggle" id="mobileLanguageToggle" aria-label="Switch language">
                    <i class="fas fa-language" aria-hidden="true"></i><span id="mobileLanguageToggleLabel">ID</span>
                </button>
            </div>
        </div>
    </div>
