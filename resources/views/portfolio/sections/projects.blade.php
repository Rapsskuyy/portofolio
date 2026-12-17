        <section id="projects" class="projects-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="projects.sectionNum">05.</span>
                    <span class="title-text" data-i18n="projects.sectionTitle">My Projects</span>
                </h2>

                <p class="section-subtitle" data-i18n="projects.subtitle">Applied portfolio showcasing Backend Systems, Fullstack Web Applications, Mobile Tools, and 3D Modeling from Grade 10 to Present</p>

                <div class="projects-grid" id="projectsGrid">
                    @forelse($codingProjects as $codingProject)
                    @php
                        $cpTitleEn = $codingProject->title;
                        $cpTitleId = $codingProject->title_id ?: $codingProject->title;
                        $cpDescEn = $codingProject->description;
                        $cpDescId = $codingProject->description_id ?: $codingProject->description;
                        $cpCatEn = ucfirst((string) $codingProject->category);
                        $cpCatId = $codingProject->category_id ? ucfirst((string) $codingProject->category_id) : $cpCatEn;
                        $cpArchEn = (string) $codingProject->architecture_diagram;
                        $cpArchId = $codingProject->architecture_diagram_id ?: $cpArchEn;
                    @endphp
                    <article class="project-card-new">
                        <div class="project-image-container">
                            <img src="{{ $codingProject->formatted_image_url }}" alt="{{ $cpTitleEn }}" class="project-img" loading="lazy" decoding="async">
                            @if($codingProject->year)
                            <div class="project-year-badge">{{ $codingProject->year }}</div>
                            @endif
                        </div>

                        <div class="project-content-new">
                            <div class="project-header-new">
                                <h3 class="project-title-new" data-i18n-en="{{ $cpTitleEn }}" data-i18n-id="{{ $cpTitleId }}">{{ $cpTitleEn }}</h3>
                                @if($codingProject->category)
                                <span class="project-category" data-i18n-en="{{ $cpCatEn }}" data-i18n-id="{{ $cpCatId }}">{{ $cpCatEn }}</span>
                                @endif
                            </div>

                            <p class="project-description-new" data-i18n-en="{{ $cpDescEn }}" data-i18n-id="{{ $cpDescId }}">{{ $cpDescEn }}</p>

                            @if($codingProject->technologies && count($codingProject->getTechnologiesArray()) > 0)
                            <div class="project-tech-stack">
                                @foreach($codingProject->getTechnologiesArray() as $tech)
                                <span class="tech-badge">{{ $tech }}</span>
                                @endforeach
                            </div>
                            @endif

                        </div>
                    </article>
                    @empty
                    <div class="empty-projects">
                        <i class="fas fa-code fa-4x"></i>
                        <p data-i18n="projects.empty">No projects uploaded yet.</p>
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
