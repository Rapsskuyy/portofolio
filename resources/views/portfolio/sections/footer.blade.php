        <footer id="contact" class="footer-modern" data-section-reveal>
            <div class="container-fluid px-4">
                <div class="footer-content">
                    <div class="footer-left footer-identity">
                        <h3 class="footer-name" data-i18n="footer.name">Raffa Nur Musyaffa</h3>
                        <p class="footer-tagline" data-i18n="footer.tagline">Aspiring Backend Systems Engineer | SMKN 1 Depok</p>
                        <p class="footer-description" data-i18n="footer.desc">Building Laravel web applications, REST APIs, and structured databases.</p>
                    </div>

                    <div class="footer-actions">
                        <section class="footer-contact-group" aria-labelledby="footer-contact-title">
                            <h4 class="footer-title" id="footer-contact-title" data-i18n="footer.contactTitle">Contact</h4>
                            <div class="footer-contact">
                                <a href="mailto:{{ config('profile.email') }}" class="contact-item">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                    <span>{{ config('profile.email') }}</span>
                                </a>
                                <a href="tel:+{{ config('profile.phone_e164') }}" class="contact-item">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <span>{{ config('profile.phone_display') }}</span>
                                </a>
                                <div class="contact-item">
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span data-i18n="footer.location">Depok, West Java, Indonesia</span>
                                </div>
                            </div>
                        </section>

                        <section class="footer-social-group" aria-labelledby="footer-social-title">
                            <h4 class="footer-title" id="footer-social-title" data-i18n="footer.followTitle">Follow Me</h4>
                            <div class="footer-social">
                                <a href="{{ config('profile.github_url') }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Open Raffa's GitHub profile">
                                    <i class="fab fa-github" aria-hidden="true"></i>
                                </a>
                                <a href="{{ config('profile.linkedin_url') }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Open Raffa's LinkedIn profile">
                                    <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                </a>
                                <a href="{{ config('profile.instagram_url') }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Open Raffa's Instagram profile">
                                    <i class="fab fa-instagram" aria-hidden="true"></i>
                                </a>
                            </div>
                            <a href="{{ asset(config('profile.cv_path')) }}" download class="btn-download-footer">
                                <i class="fas fa-download" aria-hidden="true"></i> <span data-i18n="footer.downloadCv">Download CV</span>
                            </a>
                        </section>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p class="copyright" data-i18n="footer.copyright">&copy; {{ date('Y') }} Raffa Nur Musyaffa. All rights reserved.</p>
                </div>
            </div>
        </footer>

    </main>

    <div class="modal-overlay" id="projectDetailModal" role="dialog" aria-modal="true" aria-labelledby="modal-proj-title" aria-hidden="true">
        <div class="modal-container project-detail-modal" tabindex="-1">
            <button type="button" class="modal-close" data-close-modal aria-label="Close project summary"><i class="fas fa-times" aria-hidden="true"></i></button>
            <h3 class="modal-title" id="modal-proj-title">Project Title</h3>
            <div class="project-tags-row mb-3" id="modal-proj-tech"></div>

            <div class="modal-scroll-body">
                <div class="modal-section mb-4">
                    <h4 class="modal-sec-title"><i class="fas fa-align-left me-2"></i> <span data-i18n="projects.modal.description">Description</span></h4>
                    <p id="modal-proj-desc" class="modal-sec-content">Project description goes here...</p>
                </div>

                <div class="modal-section mb-4 d-none" id="sec-architecture">
                    <h4 class="modal-sec-title"><i class="fas fa-network-wired me-2"></i> <span data-i18n="projects.modal.sysArch">System Architecture</span></h4>
                    <pre class="modal-sec-content text-box-spec" id="modal-proj-arch"></pre>
                </div>

                <div class="modal-section mb-4 d-none" id="sec-schema">
                    <h4 class="modal-sec-title"><i class="fas fa-database me-2"></i> <span data-i18n="projects.modal.dbSchema">Database Schema</span></h4>
                    <pre class="modal-sec-content text-box-spec" id="modal-proj-schema"></pre>
                </div>

                <div class="modal-section mb-4 d-none" id="sec-snippet">
                    <h4 class="modal-sec-title"><i class="fas fa-code me-2"></i> <span data-i18n="projects.modal.codeSnippet">Featured Code Snippet</span></h4>
                    <pre class="modal-sec-content code-box-spec"><code id="modal-proj-snippet"></code></pre>
                </div>

                <div class="modal-section mb-4 d-none" id="sec-github-link">
                    <h4 class="modal-sec-title"><i class="fab fa-github me-2"></i> <span data-i18n="projects.modal.sourceRepo">Source Code Repository</span></h4>
                    <a id="modal-proj-github" href="#" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn d-inline-flex align-items-center" style="padding: 10px 20px; font-size: 15px;">
                        <i class="fab fa-github me-2"></i> <span data-i18n="projects.modal.viewGithub">View on GitHub</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
