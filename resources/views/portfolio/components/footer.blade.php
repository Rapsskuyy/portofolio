<footer class="footer-base" id="contact">
    <div class="site-container footer-inner">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <span class="footer-dot" aria-hidden="true"></span>
                    <span class="footer-brand-name">rnm.sys</span>
                </div>
                <p class="footer-text">Backend developer and systems architect. Specialized in database integrity and secure web application design.</p>
                <div class="footer-status">
                    <span class="status-dot"></span>
                    <span>Available &middot; {{ config('profile.location') }}</span>
                </div>
            </div>

            <div class="footer-col">
                <div class="footer-heading">Contact</div>
                <a href="https://wa.me/{{ config('profile.phone_e164') }}" target="_blank" rel="noopener noreferrer" class="contact-row">
                    <span class="c-label">WhatsApp</span>
                    <span class="c-value">{{ config('profile.phone_display') }}</span>
                </a>
                <a href="mailto:{{ config('profile.email') }}" class="contact-row">
                    <span class="c-label">Email</span>
                    <span class="c-value">{{ config('profile.email') }}</span>
                </a>
                <a href="{{ config('profile.github_url') }}" target="_blank" rel="noopener noreferrer" class="contact-row">
                    <span class="c-label">GitHub</span>
                    <span class="c-value">{{ preg_replace('#^https?://#', '', config('profile.github_url')) }}</span>
                </a>
                <a href="{{ config('profile.linkedin_url') }}" target="_blank" rel="noopener noreferrer" class="contact-row">
                    <span class="c-label">LinkedIn</span>
                    <span class="c-value">{{ preg_replace('#^https?://(www\.)?#', '', config('profile.linkedin_url')) }}</span>
                </a>
                <a href="{{ config('profile.instagram_url') }}" target="_blank" rel="noopener noreferrer" class="contact-row">
                    <span class="c-label">Instagram</span>
                    <span class="c-value">{{ '@'.trim(parse_url(config('profile.instagram_url'), PHP_URL_PATH) ?? '', '/') }}</span>
                </a>
            </div>

            <div class="footer-col">
                <div class="footer-heading">Documents</div>
                <div class="footer-cv-card">
                    <strong>Curriculum Vitae</strong>
                    <span>Official scholarship &amp; technical dossier, PDF format.</span>
                    <a href="{{ asset(config('profile.cv_path')) }}" download class="btn-cv">Download CV.pdf</a>
                </div>
                <a href="{{ route('portfolio.guestbook') }}" class="footer-quick-link">Leave a message</a>
                <a href="{{ route('portfolio.home') }}" class="footer-quick-link">Back to homepage</a>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('profile.name') }}</span>
            <span>Laravel &middot; Tailwind &middot; Vite</span>
        </div>
    </div>
</footer>
