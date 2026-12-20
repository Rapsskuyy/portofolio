        <section id="achievements" class="achievements-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="achievements.sectionNum">06.</span>
                    <span class="title-text" data-i18n="achievements.sectionTitle">Achievements &amp; Certifications</span>
                </h2>

                <p class="section-subtitle" data-i18n="achievements.subtitle">Verified competition awards, certifications, and academic standing.</p>

                @if(isset($achievements) && $achievements->isNotEmpty())
                <div class="achievements-grid">
                    @foreach($achievements as $achievement)
                    @php
                        $achTitleEn = $achievement->title;
                        $achTitleId = $achievement->title_id ?: $achievement->title;
                        $achIssuerEn = $achievement->issuer;
                        $achIssuerId = $achievement->issuer_id ?: $achievement->issuer;
                        $achDescEn = $achievement->description ?: $achievement->description_id;
                        $achDescId = $achievement->description_id ?: $achievement->description;
                    @endphp
                    <article class="achievement-card">
                        <div class="achievement-meta">
                            <span class="achievement-badge" data-i18n="achievements.categories.{{ $achievement->category }}">{{ ucfirst($achievement->category) }}</span>
                            @if($achievement->issued_date)
                            <span class="achievement-date">{{ $achievement->issued_date }}</span>
                            @endif
                        </div>

                        <h3 class="achievement-title" data-i18n-en="{{ $achTitleEn }}" data-i18n-id="{{ $achTitleId }}">{{ $achTitleEn }}</h3>

                        <p class="achievement-issuer" data-i18n-en="{{ $achIssuerEn }}" data-i18n-id="{{ $achIssuerId }}">{{ $achIssuerEn }}</p>

                        @if($achDescEn)
                        <p class="achievement-desc" data-i18n-en="{{ $achDescEn }}" data-i18n-id="{{ $achDescId }}">{{ $achDescEn }}</p>
                        @endif

                        @if($achievement->credential_url)
                        <a href="{{ $achievement->credential_url }}" target="_blank" rel="noopener noreferrer" class="achievement-doc-link">
                            <i class="fas fa-file-alt" aria-hidden="true"></i>
                            <span data-i18n="achievements.viewDoc">View Document</span>
                        </a>
                        @endif
                    </article>
                    @endforeach
                </div>
                @else
                <p class="text-muted" data-i18n="achievements.empty">Achievements and certifications are being updated.</p>
                @endif
            </div>
        </section>
