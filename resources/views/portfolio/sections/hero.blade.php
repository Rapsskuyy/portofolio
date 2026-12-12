        <section id="home" class="hero-fullscreen">
            @php
                $heroProfileImages = [
                    asset('images/profile/profilrappa_original_raw.webp'),
                    asset('images/profile/profile.webp'),
                    asset('images/profile/rapoy122345.webp'),
                ];
            @endphp
            <div class="hero-split-container">
                <div class="hero-left">
                    <div class="hero-content hero-content--focused">
                        <span class="hero-greeting" data-i18n="hero.greeting">Hello, I'm</span>
                        <h1 class="hero-name">Raffa Nur<br>Musyaffa</h1>
                        <div class="hero-role-wrapper">
                            <span class="hero-role-label" data-i18n="hero.rolePrefix">I'm a</span>
                            <span class="hero-role" id="roleRotator">Backend Engineer</span>
                        </div>
                        <div class="hero-buttons">
                            <a href="#projects" class="btn-primary-custom">
                                <i class="fas fa-layer-group"></i> <span data-i18n="hero.btnProjects">View Projects</span>
                            </a>
                            <a href="{{ asset(config('profile.cv_path')) }}" download class="btn-download-cv">
                                <i class="fas fa-download"></i> <span data-i18n="hero.btnCv">Download CV</span>
                            </a>
                            <a href="{{ config('profile.github_url') }}" target="_blank" rel="noopener noreferrer" class="btn-github-hero">
                                <i class="fab fa-github"></i> <span data-i18n="hero.btnGithub">GitHub</span>
                            </a>
                            <a href="#contact" class="btn-secondary-custom">
                                <i class="fas fa-paper-plane"></i> <span data-i18n="hero.btnHello">Say Hello</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="hero-right">
                    <div class="hero-image-wrapper">
                        <div class="hero-image-bg"></div>
                        <img src="{{ asset('images/profile/profilrappa_original_raw.webp') }}" alt="Raffa Nur Musyaffa" id="heroProfileImage" class="hero-image" width="480" height="480" fetchpriority="high" loading="eager" decoding="async" data-hero-images='@json($heroProfileImages)' onerror="this.src='{{ asset('images/profile/profile.webp') }}'">
                        <div class="floating-card card-top-1">
                            <i class="fas fa-code"></i>
                            <span data-i18n="hero.floatingCards.card1">Backend Dev</span>
                        </div>
                        <div class="floating-card card-top-2">
                            <i class="fas fa-users"></i>
                            <span data-i18n="hero.floatingCards.card2">Team Player</span>
                        </div>
                        <div class="floating-card card-top-3">
                            <i class="fas fa-lightbulb"></i>
                            <span data-i18n="hero.floatingCards.card3">Problem Solver</span>
                        </div>
                    </div>
                </div>
                <div class="hero-tech-stack">
                    <span class="tech-stack-label" data-i18n="hero.toolsLabel">Software & Tools I Use:</span>
                    <div class="tech-marquee-container">
                        <div class="tech-marquee">
                            <div class="marquee-group">
                                <div class="tech-icon" title="VS Code"><img src="{{ asset('images/tech/vscode.svg') }}" alt="VS Code" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="GitHub"><img src="{{ asset('images/tech/github.svg') }}" alt="GitHub" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Laragon"><img src="{{ asset('images/laragon.svg') }}" alt="Laragon" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Canva"><img src="{{ asset('images/tech/canva.svg') }}" alt="Canva" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Figma"><img src="{{ asset('images/tech/figma.svg') }}" alt="Figma" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Unity Hub"><img src="{{ asset('images/tech/unity.svg') }}" alt="Unity" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Apache NetBeans"><img src="{{ asset('images/tech/netbeans.svg') }}" alt="NetBeans" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Eclipse IDE"><img src="{{ asset('images/tech/eclipse.svg') }}" alt="Eclipse" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Team Viewer"><img src="{{ asset('images/tech/teamviewer.svg') }}" alt="TeamViewer" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Blender"><img src="{{ asset('images/tech/blender.svg') }}" alt="Blender" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Laravel"><img src="{{ asset('images/tech/laravel.svg') }}" alt="Laravel" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Supabase"><img src="{{ asset('images/tech/supabase.svg') }}" alt="Supabase" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Vercel"><img src="{{ asset('images/tech/vercel.svg') }}" alt="Vercel" width="32" height="32" loading="lazy" decoding="async"></div>
                            </div>
                            <div class="marquee-group" aria-hidden="true">
                                <div class="tech-icon" title="VS Code"><img src="{{ asset('images/tech/vscode.svg') }}" alt="VS Code" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="GitHub"><img src="{{ asset('images/tech/github.svg') }}" alt="GitHub" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Laragon"><img src="{{ asset('images/laragon.svg') }}" alt="Laragon" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Canva"><img src="{{ asset('images/tech/canva.svg') }}" alt="Canva" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Figma"><img src="{{ asset('images/tech/figma.svg') }}" alt="Figma" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Unity Hub"><img src="{{ asset('images/tech/unity.svg') }}" alt="Unity" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Apache NetBeans"><img src="{{ asset('images/tech/netbeans.svg') }}" alt="NetBeans" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Eclipse IDE"><img src="{{ asset('images/tech/eclipse.svg') }}" alt="Eclipse" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Team Viewer"><img src="{{ asset('images/tech/teamviewer.svg') }}" alt="TeamViewer" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Blender"><img src="{{ asset('images/tech/blender.svg') }}" alt="Blender" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Laravel"><img src="{{ asset('images/tech/laravel.svg') }}" alt="" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Supabase"><img src="{{ asset('images/tech/supabase.svg') }}" alt="" width="32" height="32" loading="lazy" decoding="async"></div>
                                <div class="tech-icon" title="Vercel"><img src="{{ asset('images/tech/vercel.svg') }}" alt="" width="32" height="32" loading="lazy" decoding="async"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="scroll-indicator">
                <span data-i18n="hero.scrollDown">Scroll Down</span>
                <i class="fas fa-arrow-down"></i>
            </div>
        </section>
