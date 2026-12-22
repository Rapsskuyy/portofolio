function safeStorageGet(storage, key, fallback = null) {
    try {
        return storage.getItem(key);
    } catch (error) {
        return fallback;
    }
}

function safeStorageSet(storage, key, value) {
    try {
        storage.setItem(key, value);
    } catch (error) {
        // Storage can be unavailable in privacy-restricted browser sessions.
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const prefersReducedMotion = () => motionQuery.matches;
    const navLinks = document.querySelectorAll('.nav-dot, .mobile-nav-link, .mobile-more-link');
    const sections = document.querySelectorAll('section[id], footer[id]');
    const sidebarNav = document.querySelector('.sidebar-nav');

    initPortfolioSplash(prefersReducedMotion);
    initSidebarRail(sidebarNav);
    initMobileMoreNav();
    initLanguageToggle();
    // Hero portrait stays fixed (no multi-image rotation) for consistent branding.

    navLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href') || '';
            if (!href.startsWith('#')) return;
            const target = document.querySelector(href);
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
            sidebarNav?.classList.remove('is-expanded');
        });
    });

    let sectionOffsets = [];
    let docHeight = 0;
    let viewportHeight = window.innerHeight;

    function measureLayout() {
        viewportHeight = window.innerHeight;
        docHeight = document.documentElement.scrollHeight;
        sectionOffsets = Array.from(sections).map((section) => ({
            id: section.id,
            top: section.offsetTop,
        }));
    }

    function updateActiveNav() {
        const scrollY = window.pageYOffset;
        let activeId = sectionOffsets[0]?.id;
        if (viewportHeight + scrollY >= docHeight - 2) {
            activeId = sectionOffsets[sectionOffsets.length - 1]?.id;
        } else {
            sectionOffsets.forEach((section) => {
                if (scrollY >= section.top - 120) activeId = section.id;
            });
        }
        navLinks.forEach((link) => {
            const isActive = link.getAttribute('href') === `#${activeId}`;
            link.classList.toggle('active', isActive);
            if (isActive) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }

    let scrollFrame;
    const handleScroll = () => {
        if (scrollFrame) return;
        scrollFrame = window.requestAnimationFrame(() => {
            updateActiveNav();

            const scrollIndicator = document.querySelector('.scroll-indicator');
            if (scrollIndicator) scrollIndicator.style.opacity = window.pageYOffset > 100 ? '0' : '1';

            const heroRight = document.querySelector('.hero-right');
            if (heroRight && !prefersReducedMotion() && window.innerWidth >= 1200 && window.pageYOffset < viewportHeight) {
                heroRight.style.transform = `translateY(${window.pageYOffset * 0.3}px)`;
            } else if (heroRight) {
                heroRight.style.removeProperty('transform');
            }

            scrollFrame = undefined;
        });
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', () => {
        measureLayout();
        updateActiveNav();
    }, { passive: true });
    window.requestAnimationFrame(() => {
        measureLayout();
        updateActiveNav();
    });

    let roles = window.portfolioI18n?.get('hero.roles') || ['Backend Engineer', 'Software Engineering Student', 'System Architecture Enthusiast'];
    const roleEl = document.getElementById('roleRotator');
    if (roleEl && roles.length && !roles.includes(roleEl.textContent.trim())) roleEl.textContent = roles[0];
    let roleIndex = Math.max(0, roles.indexOf(roleEl?.textContent.trim()));
    window.addEventListener('portfolio:language-changed', (event) => {
        roles = event.detail?.roles || roles;
        roleIndex = 0;
        if (roleEl) roleEl.textContent = roles[roleIndex] || '';
    });
    if (roleEl && !prefersReducedMotion() && window.innerWidth > 768) {
        if (roleIndex < 0) roleIndex = 0;
        window.setInterval(() => {
            roleEl.classList.add('is-swapping');
            window.setTimeout(() => {
                roleIndex = (roleIndex + 1) % roles.length;
                roleEl.textContent = roles[roleIndex];
                roleEl.classList.remove('is-swapping');
            }, 220);
        }, 3400);
    }

    const track = document.querySelector('.testimonials-track');
    document.querySelector('.prev-btn')?.addEventListener('click', () => track?.scrollBy({ left: -530, behavior: prefersReducedMotion() ? 'auto' : 'smooth' }));
    document.querySelector('.next-btn')?.addEventListener('click', () => track?.scrollBy({ left: 530, behavior: prefersReducedMotion() ? 'auto' : 'smooth' }));

    const revealSections = document.querySelectorAll('[data-section-reveal]');
    if (!prefersReducedMotion() && 'IntersectionObserver' in window) {
        const animationObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const section = entry.target;
                if (entry.isIntersecting) {
                    section.classList.add('is-visible');
                    section.classList.remove('is-exiting');
                } else if (section.classList.contains('is-visible')) {
                    section.classList.add('is-exiting');
                }
            });
        }, { threshold: [0.05, 0.3], rootMargin: '0px 0px -32px 0px' });

        revealSections.forEach((section) => {
            section.classList.add('section-motion-pending');
            animationObserver.observe(section);
        });
    }

    function adjustMasonry() {
        // Gallery now uses a responsive 12-column CSS Bento Grid (no JS column-count override).
    }
    window.addEventListener('resize', adjustMasonry, { passive: true });
    adjustMasonry();
    initExpandableSections();
    initProjectFilters();
    initProjectModals();
    initGalleryTapCaptions();

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', () => closeModal(button.closest('[role="dialog"]')));
    });
    document.querySelectorAll('.project-detail-overlay, .modal-overlay').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) closeModal(modal);
        });
    });
    document.addEventListener('keydown', (event) => {
        const modal = document.querySelector('[role="dialog"].active');
        if (!modal) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal(modal);
        }
        if (event.key === 'Tab') trapFocus(event, modal);
    });
});

function initHeroProfileRotation(prefersReducedMotion) {
    const profileImage = document.getElementById('heroProfileImage');
    if (!profileImage || prefersReducedMotion()) return;

    let imageSources;
    try {
        imageSources = JSON.parse(profileImage.dataset.heroImages || '[]');
    } catch (error) {
        console.warn('Invalid hero image list JSON.', error);
        return;
    }

    const sources = [...new Set(imageSources.filter(Boolean))];
    if (sources.length < 2) return;

    let currentIndex = Math.max(0, sources.indexOf(profileImage.getAttribute('src')));
    let rotationTimer;

    const rotateImage = () => {
        const nextIndex = (currentIndex + 1) % sources.length;
        const nextSource = sources[nextIndex];
        const nextImage = new Image();

        nextImage.addEventListener('load', () => {
            profileImage.classList.add('is-swapping');
            window.setTimeout(() => {
                profileImage.src = nextSource;
                currentIndex = nextIndex;
                profileImage.classList.remove('is-swapping');
            }, 180);
        }, { once: true });
        nextImage.src = nextSource;
    };

    const startRotation = () => {
        if (!rotationTimer) rotationTimer = window.setInterval(rotateImage, 6000);
    };
    const stopRotation = () => {
        if (!rotationTimer) return;
        window.clearInterval(rotationTimer);
        rotationTimer = undefined;
    };

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopRotation();
        else startRotation();
    });
    startRotation();
}

function initPortfolioSplash(prefersReducedMotion) {
    const splash = document.getElementById('portfolioSplash');
    const skipButton = document.getElementById('portfolioSplashSkip');
    const splashKey = 'portfolio-splash-complete';

    if (!splash || !skipButton || prefersReducedMotion()) return;

    // The first mobile viewport is the LCP surface. Do not cover it with an
    // intentional loading delay; retain the splash for wider screens only.
    if (window.innerWidth <= 768) {
        splash.remove();
        return;
    }

    if (safeStorageGet(window.sessionStorage, splashKey) === 'true') return;

    let dismissed = false;
    let dismissTimer;
    const previousFocus = document.activeElement;
    const backgroundElements = [...document.body.children]
        .filter((element) => element !== splash && element.tagName !== 'SCRIPT')
        .map((element) => ({ element, wasInert: element.inert }));

    const dismiss = () => {
        if (dismissed) return;
        dismissed = true;
        window.clearTimeout(dismissTimer);
        splash.classList.remove('is-visible');
        splash.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('splash-active');
        backgroundElements.forEach(({ element, wasInert }) => {
            element.inert = wasInert;
        });

        safeStorageSet(window.sessionStorage, splashKey, 'true');

        document.removeEventListener('keydown', handleSplashKeydown);
        window.setTimeout(() => splash.remove(), 300);

        if (previousFocus instanceof HTMLElement && previousFocus !== document.body) {
            previousFocus.focus();
        }
    };

    const handleSplashKeydown = (event) => {
        if (event.key === 'Tab') {
            event.preventDefault();
            skipButton.focus();
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            dismiss();
        }
    };

    splash.setAttribute('aria-hidden', 'false');
    splash.classList.add('is-visible');
    skipButton.addEventListener('click', dismiss, { once: true });
    document.addEventListener('keydown', handleSplashKeydown);
    dismissTimer = window.setTimeout(dismiss, 700);
}

function initSidebarRail(sidebarNav) {
    if (!sidebarNav) return;

    sidebarNav.addEventListener('pointerenter', () => sidebarNav.classList.add('is-expanded'));
    sidebarNav.addEventListener('pointerleave', () => {
        if (!sidebarNav.contains(document.activeElement)) sidebarNav.classList.remove('is-expanded');
    });
    sidebarNav.addEventListener('focusin', () => sidebarNav.classList.add('is-expanded'));
    sidebarNav.addEventListener('focusout', () => {
        window.setTimeout(() => {
            if (!sidebarNav.contains(document.activeElement)) sidebarNav.classList.remove('is-expanded');
        });
    });
    sidebarNav.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        event.preventDefault();
        sidebarNav.classList.remove('is-expanded');
        if (document.activeElement instanceof HTMLElement) document.activeElement.blur();
    });
}

function initMobileMoreNav() {
    const toggles = [
        document.getElementById('mobileMoreToggle'),
        document.getElementById('sidebarMenuToggle'),
    ].filter(Boolean);
    const overlay = document.getElementById('mobileMorePanel');
    const closeButton = overlay?.querySelector('[data-mobile-more-close]');
    if (!toggles.length || !overlay || !closeButton) return;

    let previousFocus = null;

    const setOpen = (isOpen) => {
        if (isOpen) {
            previousFocus = document.activeElement;
            overlay.hidden = false;
            overlay.setAttribute('aria-hidden', 'false');
            toggles.forEach((toggle) => toggle.setAttribute('aria-expanded', 'true'));
            document.body.classList.add('mobile-more-open');
            window.requestAnimationFrame(() => {
                overlay.classList.add('is-open');
                closeButton.focus();
            });
            return;
        }

        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        toggles.forEach((toggle) => toggle.setAttribute('aria-expanded', 'false'));
        document.body.classList.remove('mobile-more-open');
        window.setTimeout(() => {
            if (!overlay.classList.contains('is-open')) overlay.hidden = true;
        }, 220);
        if (previousFocus instanceof HTMLElement) previousFocus.focus();
        previousFocus = null;
    };

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => setOpen(!overlay.classList.contains('is-open')));
    });
    closeButton.addEventListener('click', () => setOpen(false));
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) setOpen(false);
    });
    overlay.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    window.addEventListener('resize', () => {
        if (window.innerWidth < 1200) document.querySelector('.sidebar-nav')?.classList.remove('is-expanded');
    }, { passive: true });
    document.addEventListener('keydown', (event) => {
        if (!overlay.classList.contains('is-open')) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            setOpen(false);
            return;
        }
        if (event.key === 'Tab') trapFocus(event, overlay);
    });
}

let lastFocusedElement = null;

function getFocusableElements(container) {
    return [...container.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')]
        .filter((element) => !element.hidden && element.offsetParent !== null);
}

function openModal(modal, trigger) {
    if (!modal) return;
    lastFocusedElement = trigger || document.activeElement;
    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    window.requestAnimationFrame(() => modal.querySelector('[data-close-modal]')?.focus());
}

function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastFocusedElement instanceof HTMLElement) lastFocusedElement.focus();
    lastFocusedElement = null;
}

function trapFocus(event, modal) {
    const focusable = getFocusableElements(modal);
    if (!focusable.length) return;
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
    }
}

function initLanguageToggle() {
    const translations = window.portfolioTranslations;
    if (!translations?.en || !translations?.id) return;

    const getValue = (language, key) => key.split('.').reduce((value, part) => value?.[part], translations[language]);
    const buttons = [
        document.getElementById('languageToggle'),
        document.getElementById('mobileLanguageToggle'),
        document.getElementById('topbarLanguageToggle'),
    ].filter(Boolean);
    const routeLang = window.location.pathname === '/id' ? 'id' : window.location.pathname === '/en' ? 'en' : null;
    const initialLang = routeLang || (window.portfolioInitialLang === 'id' ? 'id' : null);
    let language = initialLang || (safeStorageGet(window.localStorage, 'portfolio-language') === 'id' ? 'id' : 'en');

    const applyLanguage = (nextLanguage) => {
        language = nextLanguage === 'id' ? 'id' : 'en';
        document.documentElement.lang = language;
        document.querySelectorAll('[data-i18n]').forEach((element) => {
            const value = getValue(language, element.dataset.i18n);
            if (typeof value === 'string') element.textContent = value;
        });
        document.querySelectorAll('[data-i18n-en][data-i18n-id]').forEach((element) => {
            const value = language === 'id' ? element.dataset.i18nId : element.dataset.i18nEn;
            if (typeof value === 'string' && value.length > 0) element.textContent = value;
        });
        document.querySelectorAll('[data-i18n-alt-en][data-i18n-alt-id]').forEach((element) => {
            const value = language === 'id' ? element.dataset.i18nAltId : element.dataset.i18nAltEn;
            if (typeof value === 'string' && value.length > 0) element.setAttribute('alt', value);
        });
        document.querySelectorAll('[data-i18n-nav]').forEach((link) => {
            const value = getValue(language, `nav.${link.dataset.i18nNav}`);
            const label = link.querySelector('.nav-dot-label');
            if (label && typeof value === 'string') label.textContent = value;
        });
        document.querySelectorAll('[data-i18n-label]').forEach((element) => {
            const value = getValue(language, element.dataset.i18nLabel);
            if (typeof value === 'string') {
                element.setAttribute('aria-label', value);
                element.title = value;
            }
        });
        const title = getValue(language, 'meta.title');
        if (typeof title === 'string') document.title = title;

        const targetLanguage = language === 'en' ? 'id' : 'en';
        const label = targetLanguage.toUpperCase();
        buttons.forEach((button) => {
            const labelElement = button.querySelector('span') || button;
            labelElement.textContent = label;
            const labelText = language === 'id' ? 'Ganti bahasa' : 'Switch language';
            button.setAttribute('aria-label', `${labelText} (${targetLanguage.toUpperCase()})`);
            button.title = labelText;
        });

        safeStorageSet(window.localStorage, 'portfolio-language', language);
        window.portfolioI18n = { get: (key) => getValue(language, key), language };
        window.dispatchEvent(new CustomEvent('portfolio:language-changed', {
            detail: { language, roles: getValue(language, 'hero.roles') },
        }));
    };

    buttons.forEach((button) => button.addEventListener('click', () => applyLanguage(language === 'en' ? 'id' : 'en')));
    applyLanguage(language);
}

function initExpandableSections() {
    const sections = [
        {
            sectionId: 'gallery',
            gridSelector: '.masonry-grid',
            itemSelector: '.masonry-item',
            controlsId: 'galleryExpandControls',
            buttonId: 'galleryExpandBtn',
            badgeId: 'galleryExpandBadge',
            desktopLimit: 9,
            tabletLimit: 2,
            mobileLimit: 2,
            itemLabelEn: 'Photos',
            itemLabelId: 'Foto'
        },
        {
            sectionId: 'projects',
            gridSelector: '.projects-grid',
            itemSelector: '.project-card-new',
            controlsId: 'projectsExpandControls',
            buttonId: 'projectsExpandBtn',
            badgeId: 'projectsExpandBadge',
            desktopLimit: 3,
            tabletLimit: 2,
            mobileLimit: 2,
            itemLabelEn: 'Projects',
            itemLabelId: 'Proyek'
        }
    ];

    sections.forEach((config) => {
        const sectionEl = document.getElementById(config.sectionId);
        if (!sectionEl) return;

        const grid = sectionEl.querySelector(config.gridSelector);
        const controls = document.getElementById(config.controlsId);
        const button = document.getElementById(config.buttonId);
        const badge = document.getElementById(config.badgeId);
        const textSpan = button ? button.querySelector('.btn-expand-text') : null;

        if (!grid || !controls || !button) return;

        const items = Array.from(grid.querySelectorAll(config.itemSelector));
        if (items.length === 0) return;

        let isExpanded = false;

        function getActiveLimit() {
            const width = window.innerWidth;
            if (width >= 1200) {
                return config.desktopLimit;
            } else if (width > 768) {
                return config.tabletLimit;
            } else {
                return config.mobileLimit;
            }
        }

        function applyVisibility(animate = false) {
            const limit = getActiveLimit();
            const total = items.length;
            const hiddenCount = Math.max(0, total - limit);

            if (total <= limit) {
                controls.classList.add('d-none');
                items.forEach((item) => {
                    item.classList.remove('expand-item-collapsed', 'expand-item-animating');
                    item.style.opacity = '1';
                    item.style.transform = 'none';
                });
                return;
            }

            controls.classList.remove('d-none');
            const isId = (window.portfolioI18n?.language || document.documentElement.lang || 'en') === 'id';
            const itemLabel = isId ? config.itemLabelId : config.itemLabelEn;

            if (isExpanded) {
                button.setAttribute('aria-expanded', 'true');
                if (textSpan) textSpan.textContent = isId ? 'Tampilkan Lebih Sedikit' : 'Show Less';
                if (badge) {
                    badge.textContent = '';
                    badge.classList.add('d-none');
                }

                items.forEach((item) => {
                    const wasHidden = item.classList.contains('expand-item-collapsed');
                    item.classList.remove('expand-item-collapsed');
                    if (wasHidden) {
                        item.querySelectorAll('img[loading="lazy"]').forEach((img) => {
                            img.loading = 'eager';
                        });
                    }
                    if (wasHidden && animate) {
                        item.classList.add('expand-item-animating');
                        window.setTimeout(() => {
                            item.classList.remove('expand-item-animating');
                        }, 500);
                    }
                    item.style.opacity = '1';
                    item.style.transform = 'none';
                });
            } else {
                button.setAttribute('aria-expanded', 'false');
                if (textSpan) textSpan.textContent = isId ? 'Lihat Selengkapnya' : 'View More';
                if (badge) {
                    badge.textContent = `+${hiddenCount} ${itemLabel}`;
                    badge.classList.remove('d-none');
                }

                items.forEach((item, index) => {
                    if (index >= limit) {
                        item.classList.add('expand-item-collapsed');
                        item.classList.remove('expand-item-animating');
                    } else {
                        item.classList.remove('expand-item-collapsed', 'expand-item-animating');
                        item.style.opacity = '1';
                        item.style.transform = 'none';
                    }
                });
            }
        }

        button.addEventListener('click', () => {
            isExpanded = !isExpanded;
            applyVisibility(true);

            if (!isExpanded) {
                const sectionRect = sectionEl.getBoundingClientRect();
                if (sectionRect.top < -50) {
                    sectionEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                applyVisibility(false);
            }, 150);
        }, { passive: true });

        window.addEventListener('portfolio:language-changed', () => {
            applyVisibility(false);
        });

        applyVisibility(false);
    });
}

function initProjectModals() {
    const activateTab = (modal, tab) => {
        if (!modal || !tab) return;
        const tablist = tab.closest('[role="tablist"]');
        if (!tablist) return;
        const targetId = tab.getAttribute('aria-controls');
        tablist.querySelectorAll('[role="tab"]').forEach((item) => {
            const isSelected = item === tab;
            item.classList.toggle('active', isSelected);
            item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
            item.setAttribute('tabindex', isSelected ? '0' : '-1');
        });
        modal.querySelectorAll('[role="tabpanel"]').forEach((panel) => {
            const isActive = panel.id === targetId;
            panel.classList.toggle('active', isActive);
            panel.hidden = !isActive;
        });
    };

    const populateQuickModal = (source) => {
        const modal = document.getElementById('projectQuickModal');
        if (!modal || !source) return null;
        const isId = (window.portfolioI18n?.language || document.documentElement.lang || 'en') === 'id';
        const titleEl = document.getElementById('projectQuickTitle');
        const yearEl = document.getElementById('projectQuickYear');
        const catEl = document.getElementById('projectQuickCategory');
        const descEl = document.getElementById('projectQuickDesc');
        const techEl = document.getElementById('projectQuickTech');
        const imgWrap = document.getElementById('projectQuickImageWrap');
        const imgEl = document.getElementById('projectQuickImage');
        const demoEl = document.getElementById('projectQuickDemo');
        const githubEl = document.getElementById('projectQuickGithub');

        const title = isId ? (source.dataset.titleId || source.dataset.titleEn) : source.dataset.titleEn;
        const desc = isId ? (source.dataset.descId || source.dataset.descEn) : source.dataset.descEn;
        const cat = isId ? (source.dataset.catId || source.dataset.catEn) : source.dataset.catEn;

        if (titleEl) titleEl.textContent = title || 'Project';
        if (yearEl) {
            yearEl.textContent = source.dataset.year || '';
            yearEl.hidden = !source.dataset.year;
        }
        if (catEl) {
            catEl.textContent = cat || '';
            catEl.hidden = !cat;
        }
        if (descEl) descEl.textContent = desc || '';

        if (techEl) {
            techEl.innerHTML = '';
            const items = (source.dataset.tech || '').split(',').map((t) => t.trim()).filter(Boolean);
            items.forEach((tech) => {
                const badge = document.createElement('span');
                badge.className = 'tech-badge';
                badge.textContent = tech;
                techEl.appendChild(badge);
            });
            techEl.hidden = items.length === 0;
        }

        if (imgWrap && imgEl) {
            const imgSrc = source.dataset.image || '';
            if (imgSrc) {
                imgEl.src = imgSrc;
                imgEl.alt = title || 'Project preview';
                imgWrap.hidden = false;
            } else {
                imgWrap.hidden = true;
            }
        }

        if (demoEl) {
            const demoUrl = source.dataset.demo || '';
            const safeDemo = /^https?:\/\//i.test(demoUrl) ? demoUrl : '';
            demoEl.hidden = !safeDemo;
            if (safeDemo) demoEl.href = safeDemo;
        }

        if (githubEl) {
            const githubUrl = source.dataset.github || '';
            const safeGithub = /^https?:\/\//i.test(githubUrl) ? githubUrl : '';
            githubEl.hidden = !safeGithub;
            if (safeGithub) githubEl.href = safeGithub;
        }

        return modal;
    };

    document.querySelectorAll('.project-card--interactive').forEach((card) => {
        card.addEventListener('click', (event) => {
            if (event.target.closest('a[href]')) return;
            const trigger = event.target.closest('button') || card.querySelector('button') || card;
            const detailId = card.dataset.projectDetailTrigger;
            if (detailId) {
                const modal = document.getElementById(`projectDetailModal${detailId}`);
                if (!modal) return;
                const firstTab = modal.querySelector('[role="tab"]');
                if (firstTab) activateTab(modal, firstTab);
                openModal(modal, trigger);
                return;
            }
            if (card.hasAttribute('data-project-quick-trigger')) {
                const modal = populateQuickModal(card);
                openModal(modal, trigger);
            }
        });
    });

    document.querySelectorAll('.project-detail-overlay [role="tab"]').forEach((tab) => {
        tab.addEventListener('click', () => {
            activateTab(tab.closest('.project-detail-overlay'), tab);
        });
        tab.addEventListener('keydown', (event) => {
            const tablist = tab.closest('[role="tablist"]');
            if (!tablist) return;
            const tabs = [...tablist.querySelectorAll('[role="tab"]')];
            const index = tabs.indexOf(tab);
            let nextIndex = -1;
            if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
            if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
            if (event.key === 'Home') nextIndex = 0;
            if (event.key === 'End') nextIndex = tabs.length - 1;
            if (nextIndex === -1) return;
            event.preventDefault();
            tabs[nextIndex].focus();
            activateTab(tab.closest('.project-detail-overlay'), tabs[nextIndex]);
        });
    });
}

function initGalleryTapCaptions() {
    const cards = [...document.querySelectorAll('[data-gallery-card]')];
    if (!cards.length) return;

    const closeAll = (except = null) => {
        cards.forEach((card) => {
            if (card === except) return;
            card.classList.remove('is-tapped');
            card.setAttribute('aria-expanded', 'false');
        });
    };

    cards.forEach((card) => {
        const toggle = () => {
            const nextState = !card.classList.contains('is-tapped');
            closeAll(card);
            card.classList.toggle('is-tapped', nextState);
            card.setAttribute('aria-expanded', nextState ? 'true' : 'false');
        };

        card.addEventListener('click', (event) => {
            if (event.target.closest('a[href]')) return;
            toggle();
        });
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggle();
            } else if (event.key === 'Escape') {
                closeAll();
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('[data-gallery-card]')) closeAll();
    });
}

function initProjectFilters() {
    const buttons = [...document.querySelectorAll('[data-project-filter]')];
    const cards = [...document.querySelectorAll('#projectsGrid .project-card-new')];
    const controls = document.getElementById('projectsExpandControls');
    if (!buttons.length || !cards.length) return;

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.projectFilter || 'all';
            buttons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });

            if (filter === 'all') {
                cards.forEach((card) => {
                    card.hidden = false;
                });
                if (controls) controls.classList.remove('d-none');
                return;
            }

            if (controls) controls.classList.add('d-none');
            cards.forEach((card) => {
                const matches = card.dataset.filterGroup === filter;
                card.hidden = !matches;
                if (matches) {
                    card.classList.remove('expand-item-collapsed');
                    card.style.opacity = '1';
                    card.style.transform = 'none';
                    card.querySelectorAll('img[loading="lazy"]').forEach((img) => {
                        img.loading = 'eager';
                    });
                }
            });
        });
    });
}

