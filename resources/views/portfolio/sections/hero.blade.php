        <section id="home" class="hero-fullscreen">
            <div class="hero-split-container">
                <div class="hero-left">
                    <div class="hero-content hero-content--focused">
                        <span class="hero-greeting" data-i18n="hero.greeting">Hello, I'm</span>
                        <h1 class="hero-name">Raffa Nur <br>Musyaffa</h1>
                        <div class="hero-role-wrapper">
                            <span class="hero-role-label" data-i18n="hero.rolePrefix">I'm a</span>
                            <span class="hero-role" id="roleRotator">Backend Engineer</span>
                        </div>
                        <p class="hero-value-prop" data-i18n="hero.valueProp">Grade 12 PPLG student at SMKN 1 Depok building secure Laravel web systems: E-Voting for 1,000-1,500 school members, 4-month industry internship, 2x OPSM 2026 Absolute Winner (West Java), and OSBN 2026 Gold Medal.</p>
                        <div class="hero-buttons hero-buttons--refined">
                            <a href="#projects" class="btn-primary-custom">
                                <i class="fas fa-layer-group" aria-hidden="true"></i> <span data-i18n="hero.btnProjects">View Case Studies</span>
                            </a>
                            <a href="{{ asset(config('profile.cv_path')) }}" download="CV-Raffa-Nur-Musyaffa.pdf" class="btn-download-cv btn-cv-outline">
                                <i class="fas fa-download" aria-hidden="true"></i> <span data-i18n="hero.btnCv">Download CV (PDF)</span>
                            </a>
                            <div class="hero-icon-links" aria-label="Developer profiles">
                                <a href="{{ config('profile.github_url') }}" target="_blank" rel="noopener noreferrer" class="hero-icon-link" aria-label="Open Raffa's GitHub profile" title="GitHub">
                                    <i class="fab fa-github" aria-hidden="true"></i>
                                </a>
                                <a href="{{ config('profile.linkedin_url') }}" target="_blank" rel="noopener noreferrer" class="hero-icon-link" aria-label="Open Raffa's LinkedIn profile" title="LinkedIn">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-right">
                    <div class="hero-image-wrapper">
                        <div class="hero-image-bg"></div>
                        <img src="{{ asset('images/profile/profilrappa_original_raw.webp') }}" alt="Raffa Nur Musyaffa" id="heroProfileImage" class="hero-image" width="480" height="480" fetchpriority="high" loading="eager" decoding="async">
                        <div class="floating-card card-top-1">
                            <i class="fas fa-code" aria-hidden="true"></i>
                            <span data-i18n="hero.floatingCards.card1">Backend Dev</span>
                        </div>
                        <div class="floating-card card-top-2">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span data-i18n="hero.floatingCards.card2">Team Player</span>
                        </div>
                        <div class="floating-card card-top-3">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                            <span data-i18n="hero.floatingCards.card3">Problem Solver</span>
                        </div>
                    </div>
                </div>
                <div class="hero-tech-stack">
                    <span class="tech-stack-label" data-i18n="hero.toolsLabel">Core Backend &amp; Web Stack:</span>
                    <div class="hero-core-tools" role="list" aria-label="Core backend and web tools">
                        <div class="hero-core-tool" role="listitem" title="PHP">
                            <img src="{{ asset('images/tech/php.svg') }}" alt="PHP" width="22" height="12" loading="eager" decoding="async">
                            <span>PHP</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="JavaScript">
                            <img src="{{ asset('images/tech/javascript.svg') }}" alt="JavaScript" width="20" height="20" loading="eager" decoding="async">
                            <span>JavaScript</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Laravel">
                            <img src="{{ asset('images/tech/laravel.svg') }}" alt="Laravel" width="20" height="20" loading="eager" decoding="async">
                            <span>Laravel</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Inertia.js">
                            <img src="{{ asset('images/tech/inertia.svg') }}" alt="Inertia.js" width="20" height="20" loading="eager" decoding="async">
                            <span>Inertia.js</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="React">
                            <img src="{{ asset('images/tech/react.svg') }}" alt="React" width="20" height="20" loading="eager" decoding="async">
                            <span>React</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="MySQL">
                            <img src="{{ asset('images/tech/mysql.svg') }}" alt="MySQL" width="20" height="20" loading="eager" decoding="async">
                            <span>MySQL</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Bootstrap">
                            <img src="{{ asset('images/tech/bootstrap.svg') }}" alt="Bootstrap" width="20" height="20" loading="eager" decoding="async">
                            <span>Bootstrap</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Supabase">
                            <img src="{{ asset('images/tech/supabase.svg') }}" alt="Supabase" width="20" height="20" loading="eager" decoding="async">
                            <span>Supabase</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Vercel">
                            <img src="{{ asset('images/tech/vercel.svg') }}" alt="Vercel" width="20" height="20" loading="eager" decoding="async">
                            <span>Vercel</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Git">
                            <img src="{{ asset('images/tech/git.svg') }}" alt="Git" width="20" height="20" loading="eager" decoding="async">
                            <span>Git</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="GitHub">
                            <img src="{{ asset('images/tech/github.svg') }}" alt="GitHub" width="20" height="20" loading="eager" decoding="async">
                            <span>GitHub</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Laragon">
                            <img src="{{ asset('images/laragon.svg') }}" alt="Laragon" width="20" height="20" loading="eager" decoding="async">
                            <span>Laragon</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="VS Code">
                            <img src="{{ asset('images/tech/vscode.svg') }}" alt="VS Code" width="20" height="20" loading="eager" decoding="async">
                            <span>VS Code</span>
                        </div>
                        <div class="hero-core-tool" role="listitem" title="Figma">
                            <img src="{{ asset('images/tech/figma.svg') }}" alt="Figma" width="20" height="20" loading="eager" decoding="async">
                            <span>Figma</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
