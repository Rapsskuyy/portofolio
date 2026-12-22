        <footer id="contact" class="footer-modern" data-section-reveal>
            <div class="container-fluid px-4">
                <div class="footer-content">
                    <div class="footer-left footer-identity">
                        <h3 class="footer-name" data-i18n="footer.name">Raffa Nur Musyaffa</h3>
                        <p class="footer-tagline" data-i18n="footer.tagline">Aspiring Backend Systems Engineer | SMKN 1 Depok</p>
                        <p class="footer-description" data-i18n="footer.desc">Building Laravel web applications, REST APIs, and structured databases.</p>
                        <p class="footer-availability"><span class="footer-availability-dot" aria-hidden="true"></span><span data-i18n="footer.availability">Open for Backend Internship / Collaboration 2027</span></p>
                    </div>

                    <div class="footer-actions">
                        <section class="footer-contact-group" aria-labelledby="footer-contact-title">
                            <h4 class="footer-title" id="footer-contact-title" data-i18n="footer.contactTitle">Contact</h4>
                            <div class="footer-contact">
                                <a href="mailto:{{ config('profile.email') }}" class="contact-item">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                    <span>{{ config('profile.email') }}</span>
                                </a>
                                <a href="https://wa.me/{{ config('profile.phone_e164') }}" target="_blank" rel="noopener noreferrer" class="contact-item contact-item--wa">
                                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                    <span data-i18n="footer.whatsapp">Chat on WhatsApp</span>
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
