        <section id="projects" class="projects-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="projects.sectionNum">05.</span>
                    <span class="title-text" data-i18n="projects.sectionTitle">My Projects</span>
                </h2>

                <p class="section-subtitle" data-i18n="projects.subtitle">Applied portfolio showcasing Backend Systems, Fullstack Web Applications, Mobile Tools, and 3D Modeling from Grade 10 to Present</p>

                <div class="projects-grid" id="projectsGrid">
                    @php
                        $projectTranslationKeys = [
                            'System E-vote' => 'evote',
                            '3D Classroom Environment' => 'classroom3d',
                            '3D Fantasy Sword Asset' => 'sword3d',
                            'Portfolio UI/UX Concept' => 'portoUi',
                            'Course Platform UI/UX - PT Komari' => 'komariUi',
                            "McDonald's Landing Page Clone" => 'mcdClone',
                            'SMKN 1 Depok School Canteen App' => 'canteenApp',
                            'Wandek Airlines Ticketing System' => 'wandekAirlines',
                            'PT Komari Online Learning Portal' => 'komariPortal',
                            'Sarpras School Asset Borrowing System' => 'sarpras',
                            'Notes Management RESTful API' => 'notesApi',
                            'Interactive Laravel AI Chatbot' => 'chatbot',
                            'Student Academic Assessment & CRUD System' => 'assessmentCrud',
                        ];
                    @endphp
                    @forelse($codingProjects as $codingProject)
                    @php
                        $normalizedProjectTitle = str_replace("\u{2014}", '-', $codingProject->title);
                        $normalizedProjectTitle = str_replace(' - ', ' - ', preg_replace('/\s*-\s*/', ' - ', $normalizedProjectTitle));
                        $projectTranslationKey = $projectTranslationKeys[$normalizedProjectTitle] ?? $projectTranslationKeys[$codingProject->title] ?? null;
                    @endphp
                    <article class="project-card-new"
                         data-title="{{ $codingProject->title }}"
                         @if($codingProject->title_id)
                         data-title-en="{{ $codingProject->title }}"
                         data-title-id="{{ $codingProject->title_id }}"
                         @endif
                         data-desc="{{ $codingProject->description }}"
                         @if($codingProject->description_id)
                         data-desc-en="{{ $codingProject->description }}"
                         data-desc-id="{{ $codingProject->description_id }}"
                         @endif
                         @if($projectTranslationKey)
                         data-i18n-title-key="projects.items.{{ $projectTranslationKey }}.title"
                         data-i18n-desc-key="projects.items.{{ $projectTranslationKey }}.desc"
                         @endif
                         data-tech="{{ is_array($codingProject->technologies) ? implode(',', $codingProject->technologies) : '' }}"
                         data-arch="{{ $codingProject->architecture_diagram }}"
                         data-schema="{{ $codingProject->database_schema }}"
                         data-snippet="{{ $codingProject->code_snippet }}"
                         data-github="{{ $codingProject->github_url }}">
                        <div class="project-image-container">
                            <img src="{{ $codingProject->formatted_image_url }}" alt="{{ $codingProject->title }}" class="project-img" loading="lazy" decoding="async">
                            @if($codingProject->year)
                            <div class="project-year-badge">{{ $codingProject->year }}</div>
                            @endif
                        </div>

                        <div class="project-content-new">
                            <div class="project-header-new">
                                <h3 class="project-title-new"
                                    @if($codingProject->title_id)
                                    data-i18n-en="{{ $codingProject->title }}"
                                    data-i18n-id="{{ $codingProject->title_id }}"
                                    @elseif($projectTranslationKey)
                                    data-i18n="projects.items.{{ $projectTranslationKey }}.title"
                                    @endif>{{ $codingProject->title }}</h3>
                                @if($codingProject->category)
                                <span class="project-category">{{ ucfirst($codingProject->category) }}</span>
                                @endif
                            </div>

                            <p class="project-description-new"
                               @if($codingProject->description_id)
                               data-i18n-en="{{ $codingProject->description }}"
                               data-i18n-id="{{ $codingProject->description_id }}"
                               @elseif($projectTranslationKey)
                               data-i18n="projects.items.{{ $projectTranslationKey }}.desc"
                               @endif>{{ $codingProject->description }}</p>

                            @if($codingProject->technologies && count($codingProject->getTechnologiesArray()) > 0)
                            <div class="project-tech-stack">
                                @foreach($codingProject->getTechnologiesArray() as $tech)
                                <span class="tech-badge">{{ $tech }}</span>
                                @endforeach
                            </div>
                            @endif

                            <div class="project-links-new">
                                <button type="button" class="project-link-btn detail-btn project-card-open" data-project-modal-trigger aria-label="Open project summary for {{ $codingProject->title }}">
                                    <i class="fas fa-eye" aria-hidden="true"></i> <span data-i18n="projects.quickView">Quick View</span>
                                </button>
                                @if($codingProject->demo_url)
                                <a href="{{ $codingProject->demo_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn demo-btn">
                                    <i class="fas fa-external-link-alt"></i> Live Demo
                                </a>
                                @endif
                                @if($codingProject->github_url)
                                <a href="{{ $codingProject->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn">
                                    <i class="fab fa-github"></i> <span data-i18n="projects.repo">Repository</span>
                                </a>
                                @endif
                                @if($codingProject->projectDetail)
                                <button type="button" class="project-link-btn detail-btn" data-project-detail-trigger="{{ $codingProject->id }}">
                                    <i class="fas fa-layer-group"></i> View Details
                                </button>
                                @endif
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="empty-projects">
                        <i class="fas fa-code fa-4x"></i>
                        <p>No projects uploaded yet.</p>
                    </div>
                    @endforelse
                </div>

                @if(count($codingProjects) > 2)
                <div class="expand-controls-wrapper d-none" id="projectsExpandControls">
                    <button type="button" class="btn-expand-toggle" id="projectsExpandBtn" aria-expanded="false" aria-controls="projectsGrid">
                        <span class="btn-expand-text" data-i18n="projects.viewMore">View More</span>
                        <span class="btn-expand-badge d-none" id="projectsExpandBadge"></span>
                        <i class="fas fa-chevron-down btn-expand-icon" aria-hidden="true"></i>
                    </button>
                </div>
                @endif
            </div>
        </section>
