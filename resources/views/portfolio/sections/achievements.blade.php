        @if(isset($achievements) && $achievements->isNotEmpty())
        <section id="achievements" class="achievements-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="achievements.sectionNum">07.</span>
                    <span class="title-text" data-i18n="achievements.sectionTitle">Achievements &amp; Credentials</span>
                </h2>

                <p class="section-subtitle" data-i18n="achievements.subtitle">Verified competition certificates, internship completion records, and recommendation letters.</p>

                <div class="achievements-grid">
                    @foreach($achievements as $achievement)
                    <article class="achievement-card">
                        <div class="achievement-meta">
                            <span class="achievement-badge" data-i18n="achievements.categories.{{ $achievement->category }}">{{ ucfirst($achievement->category) }}</span>
                            @if($achievement->issued_date)
                            <span class="achievement-date">{{ $achievement->issued_date }}</span>
                            @endif
                        </div>

                        <h3 class="achievement-title"
                            @if($achievement->title_id)
                            data-i18n-en="{{ $achievement->title }}"
                            data-i18n-id="{{ $achievement->title_id }}"
                            @endif>{{ $achievement->title }}</h3>

                        <p class="achievement-issuer">{{ $achievement->issuer }}</p>

                        @if($achievement->description)
                        <p class="achievement-desc"
                           @if($achievement->description_id)
                           data-i18n-en="{{ $achievement->description }}"
                           data-i18n-id="{{ $achievement->description_id }}"
                           @endif>{{ $achievement->description }}</p>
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
            </div>
        </section>
        @endif
