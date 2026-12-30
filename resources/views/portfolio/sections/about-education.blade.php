        <section id="about" class="about-section-new" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="about.sectionNum">01.</span>
                    <span class="title-text" data-i18n="about.sectionTitle">About Me</span>
                </h2>

                <div class="about-container-new">
                    <div class="about-main-content">
                        <div class="about-intro-card">
                            <div class="intro-header">
                                <h3 class="intro-title" data-i18n="about.introTitle">Hello!</h3>
                                <div class="intro-badge" data-i18n="about.badge">Backend Engineer Student · Target: B.Sc. Computer Engineering 2027</div>
                            </div>

                            <div class="intro-body">
                                <p class="intro-text" data-i18n="about.bio1">
                                    I am Raffa Nur Musyaffa, a 12th-grade student at SMKN 1 Depok majoring in Software Engineering and Game Development (PPLG).
                                </p>

                                <p class="intro-text" data-i18n="about.bio2">
                                    I maintain an 88.10/100 report card average (ranked #1 in class, Grade 11), earned 2x Absolute Winner (West Java) and Gold Medals at OPSM 2026 plus an OSBN 2026 Gold Medal, and served two terms each in MPK and OSIS.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="about-sidebar">
                        <div class="info-card card-education">
                            <div class="info-card-icon">
                                <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                            </div>
                            <div class="info-card-content">
                                <h4 data-i18n="about.studyGoalTitle">Study Goal &amp; Why Türkiye?</h4>
                                <p data-i18n="about.studyGoalDesc">Targeting Computer Engineering in Türkiye (METU, İTÜ, Boğaziçi University) to deepen backend architecture and system security for schools and public services.</p>
                                <ul class="study-goal-points">
                                    <li data-i18n="about.whyTurkey.problem">Problem: Many school and public-service workflows remain manual, slow, or fragile on low-spec devices.</li>
                                    <li data-i18n="about.whyTurkey.why">Why Türkiye: Strong public engineering programs in English with applied systems and security research.</li>
                                    <li data-i18n="about.whyTurkey.impact">5-Year Impact: Return to design reliable, accessible digital infrastructure for education and public institutions.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="education" class="education-modern" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="education.sectionNum">02.</span>
                    <span class="title-text" data-i18n="education.sectionTitle">Education</span>
                </h2>

                <div class="education-grid">
                    @forelse($educations as $education)
                    @php
                        $isSmkn1Depok = str_contains(strtolower((string) $education->institution), 'smkn 1 depok');
                        $rawEnd = trim((string) $education->end_year);
                        $isLegacySmkPeriod = $isSmkn1Depok && $rawEnd !== '' && (str_contains($rawEnd, '2026/2027') || str_contains($rawEnd, '2027'));
                        $periodEn = $isLegacySmkPeriod
                            ? '2024 - 2027 (Expected)'
                            : $education->start_year.' - '.($education->end_year ?: 'Present');
                        $periodId = $isLegacySmkPeriod
                            ? '2024 - 2027 (Perkiraan)'
                            : $education->start_year.' - '.($education->end_year ?: 'Sekarang');
                        $eduDescEn = (string) ($education->description ?: $education->description_id);
                        $eduDescId = (string) ($education->description_id ?: $education->description);
                        if ($isSmkn1Depok) {
                            $eduDescEn = str_replace('88-91/100', '88.10/100', $eduDescEn);
                            $eduDescId = str_replace(['88-91/100', '88.10/100'], '88,10/100', $eduDescId);
                            $descAlreadyHasAvg = str_contains($eduDescEn, '88.10');
                        } else {
                            $descAlreadyHasAvg = false;
                        }
                    @endphp
                    <div class="education-card-modern">
                        <div class="education-year" data-i18n-en="{{ $periodEn }}" data-i18n-id="{{ $periodId }}">{{ $periodEn }}</div>
                        <h3 class="education-institution" data-i18n-en="{{ $education->institution }}" data-i18n-id="{{ $education->institution_id ?: $education->institution }}">{{ $education->institution }}</h3>
                        <p class="education-degree" data-i18n-en="{{ $education->degree }}" data-i18n-id="{{ $education->degree_id ?: $education->degree }}">{{ $education->degree }}</p>
                        <p class="education-field" data-i18n-en="{{ $education->field_of_study }}" data-i18n-id="{{ $education->field_of_study_id ?: $education->field_of_study }}">{{ $education->field_of_study }}</p>
                        @if($isSmkn1Depok && !$descAlreadyHasAvg)
                        <p class="education-highlight" data-i18n="education.smkHighlight">Report card average: 88.10/100 · Ranked #1 in class (Grade 11) · Consistently Top 10.</p>
                        @endif
                        @if($eduDescEn || $eduDescId)
                        <p class="education-desc" data-i18n-en="{{ $eduDescEn }}" data-i18n-id="{{ $eduDescId }}">{{ $eduDescEn }}</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-muted" data-i18n="education.empty">No education records found.</p>
                    @endforelse
                </div>
            </div>
        </section>
