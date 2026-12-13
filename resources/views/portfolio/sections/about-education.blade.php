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
                                <div class="intro-badge" data-i18n="about.badge">Student Developer &amp; Scholar Aspirant</div>
                            </div>

                            <div class="intro-body">
                                <p class="intro-text" data-i18n="about.bio1">
                                    I am Raffa Nur Musyaffa, an 11th-grade student at SMKN 1 Depok majoring in Software Engineering and Game Development (PPLG).
                                </p>

                                <p class="intro-text" data-i18n="about.bio2">
                                    I have a deep commitment to programming, particularly in Backend Engineering and Systems Architecture. Beyond academic coursework, I actively serve in school governance organizations (MPK &amp; OSIS), cultivating strong leadership, public communication, and collaborative problem-solving skills.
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
                                <p data-i18n="about.studyGoalDesc">Pursuing an undergraduate degree in Computer Science or Software Engineering to deepen my foundation in distributed backend systems, database reliability, and secure software architecture for scalable public-sector and educational technology.</p>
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
                        $periodEn = $education->start_year.' - '.($education->end_year ?: 'Present');
                        $periodId = $education->start_year.' - '.($education->end_year ?: 'Sekarang');
                    @endphp
                    <div class="education-card-modern">
                        <div class="education-year" data-i18n-en="{{ $periodEn }}" data-i18n-id="{{ $periodId }}">{{ $periodEn }}</div>
                        <h3 class="education-institution" data-i18n-en="{{ $education->institution }}" data-i18n-id="{{ $education->institution_id ?: $education->institution }}">{{ $education->institution }}</h3>
                        <p class="education-degree" data-i18n-en="{{ $education->degree }}" data-i18n-id="{{ $education->degree_id ?: $education->degree }}">{{ $education->degree }}</p>
                        <p class="education-field" data-i18n-en="{{ $education->field_of_study }}" data-i18n-id="{{ $education->field_of_study_id ?: $education->field_of_study }}">{{ $education->field_of_study }}</p>
                        @if($education->description || $education->description_id)
                        <p class="education-desc" data-i18n-en="{{ $education->description ?: $education->description_id }}" data-i18n-id="{{ $education->description_id ?: $education->description }}">{{ $education->description ?: $education->description_id }}</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-muted" data-i18n="education.empty">No education records found.</p>
                    @endforelse
                </div>
            </div>
        </section>
