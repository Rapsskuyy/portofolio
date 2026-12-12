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
                                <div class="intro-badge" data-i18n="about.badge">Student Developer & Scholar Aspirant</div>
                            </div>

                            <div class="intro-body">
                                <p class="intro-text" data-i18n="about.bio1">
                                    I am <strong>Raffa Nur Musyaffa</strong>, an 11th-grade student at <strong>SMKN 1 Depok</strong> majoring in Software Engineering and Game Development (PPLG).
                                </p>

                                <p class="intro-text" data-i18n="about.bio2">
                                    I have a deep commitment to programming, particularly in <strong>Backend Engineering and Systems Architecture</strong>. Beyond academic coursework, I actively serve in school governance organizations (MPK & OSIS), cultivating strong leadership, public communication, and collaborative problem-solving skills.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="about-sidebar">
                        <div class="info-card card-education">
                            <div class="info-card-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div class="info-card-content">
                                <h4 data-i18n="about.studyGoalTitle">Study Goal</h4>
                                <p data-i18n="about.studyGoalDesc">I hope to earn a university scholarship to study Computer Science or Software Engineering and work toward becoming a Backend Systems Engineer.</p>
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
                    @php
                        $educationTranslationKeys = [
                            'SDN Cibubur 10' => 'sd',
                            'SMPN 15 Depok' => 'smp',
                            'SMKN 1 Depok' => 'smk',
                        ];
                    @endphp
                    @forelse($educations as $education)
                    @php $educationTranslationKey = $educationTranslationKeys[$education->institution] ?? null; @endphp
                    <div class="education-card-modern">
                        <div class="education-year">{{ $education->start_year }} - {{ $education->end_year ?? 'Now' }}</div>
                        <h3 class="education-institution">{{ $education->institution }}</h3>
                        <p class="education-degree" @if($educationTranslationKey) data-i18n="education.{{ $educationTranslationKey }}.degree" @endif>{{ $education->degree }}</p>
                        <p class="education-field" @if($educationTranslationKey) data-i18n="education.{{ $educationTranslationKey }}.field" @endif>{{ $education->field_of_study }}</p>
                        @if($education->description)
                        <p class="education-desc" @if($educationTranslationKey) data-i18n="education.{{ $educationTranslationKey }}.desc" @endif>{{ $education->description }}</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-muted">No education records found</p>
                    @endforelse
                </div>
            </div>
        </section>
