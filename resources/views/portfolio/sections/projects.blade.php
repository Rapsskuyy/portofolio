        <section id="projects" class="projects-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="projects.sectionNum">05.</span>
                    <span class="title-text" data-i18n="projects.sectionTitle">My Projects</span>
                </h2>

                <p class="section-subtitle" data-i18n="projects.subtitle">Applied portfolio showcasing Backend Systems, Fullstack Web Applications, Mobile Tools, and 3D Modeling from Grade 10 to Present</p>

                <div class="project-filter-bar" role="tablist" aria-label="Filter projects by category">
                    <button type="button" class="project-filter-btn active" role="tab" aria-selected="true" data-project-filter="all" data-i18n="projects.filters.all">All</button>
                    <button type="button" class="project-filter-btn" role="tab" aria-selected="false" data-project-filter="web" data-i18n="projects.filters.web">Backend &amp; Web</button>
                    <button type="button" class="project-filter-btn" role="tab" aria-selected="false" data-project-filter="mobile" data-i18n="projects.filters.mobile">Mobile</button>
                    <button type="button" class="project-filter-btn" role="tab" aria-selected="false" data-project-filter="3d" data-i18n="projects.filters.3d">3D &amp; Game</button>
                    <button type="button" class="project-filter-btn" role="tab" aria-selected="false" data-project-filter="uiux" data-i18n="projects.filters.uiux">UI/UX</button>
                </div>

                @php
                    $caseStudies = config('project-case-studies', []);
                @endphp

                <div class="projects-grid" id="projectsGrid">
                    @forelse($codingProjects as $codingProject)
                    @php
                        $cpTitleEn = $codingProject->title;
                        $cpTitleId = $codingProject->title_id ?: $codingProject->title;
                        $cpDescEn = $codingProject->description;
                        $cpDescId = $codingProject->description_id ?: $codingProject->description;
                        $cpCatEn = ucfirst((string) $codingProject->category);
                        $cpCatId = $codingProject->category_id ? ucfirst((string) $codingProject->category_id) : $cpCatEn;
                        $caseStudy = null;
                        $normalizedTitleKey = strtolower(trim($cpTitleEn));
                        foreach ($caseStudies as $csKey => $csCandidate) {
                            $aliases = $csCandidate['aliases'] ?? [$csKey];
                            if (in_array($normalizedTitleKey, $aliases, true)) {
                                $caseStudy = $csCandidate;
                                break;
                            }
                        }
                        $isFlagship = !empty($caseStudy['featured']);
                        $isUpcoming = !empty($caseStudy['is_upcoming']);
                        $techList = !empty($caseStudy['stack_override'])
                            ? $caseStudy['stack_override']
                            : $codingProject->getTechnologiesArray();
                        $hasDetail = (bool) $codingProject->projectDetail;
                        $filterHaystack = strtolower($cpTitleEn.' '.$cpCatEn.' '.implode(' ', $techList));
                        if (str_contains($filterHaystack, 'roblox') || str_contains($filterHaystack, 'blender') || str_contains($filterHaystack, '3d') || str_contains($filterHaystack, 'unity')) {
                            $filterGroup = '3d';
                        } elseif (str_contains($filterHaystack, 'mobile') || str_contains($filterHaystack, 'android') || str_contains($filterHaystack, 'kotlin')) {
                            $filterGroup = 'mobile';
                        } elseif (str_contains($filterHaystack, 'ui/ux') || str_contains($filterHaystack, 'figma') || str_contains($filterHaystack, 'design')) {
                            $filterGroup = 'uiux';
                        } else {
                            $filterGroup = 'web';
                        }
                    @endphp
                    <article class="project-card-new project-card--interactive {{ $isFlagship ? 'project-card--flagship' : '' }}"
                        data-filter-group="{{ $filterGroup }}"
                        @if($hasDetail)
                            data-project-detail-trigger="{{ $codingProject->id }}"
                        @else
                            data-project-quick-trigger
                            data-title-en="{{ $cpTitleEn }}"
                            data-title-id="{{ $cpTitleId }}"
                            data-desc-en="{{ $cpDescEn }}"
                            data-desc-id="{{ $cpDescId }}"
                            data-year="{{ $codingProject->year }}"
                            data-cat-en="{{ $cpCatEn }}"
                            data-cat-id="{{ $cpCatId }}"
                            data-tech="{{ implode(',', $techList) }}"
                            data-image="{{ $codingProject->formatted_image_url }}"
                            data-github="{{ $codingProject->github_url }}"
                            data-demo="{{ $codingProject->demo_url }}"
                        @endif>
                        <div class="project-image-container">
                            @if($isUpcoming && empty($codingProject->image_url))
                                <div class="project-blueprint-frame" aria-hidden="true">
                                    <span class="project-blueprint-kicker" data-i18n-en="IN DEVELOPMENT" data-i18n-id="DALAM PENGEMBANGAN">IN DEVELOPMENT</span>
                                    <strong class="project-blueprint-title">{{ $caseStudy['blueprint_title'] ?? $cpTitleEn }}</strong>
                                    <span class="project-blueprint-sub" data-i18n-en="{{ $caseStudy['blueprint_subtitle']['en'] ?? 'Target 2027' }}" data-i18n-id="{{ $caseStudy['blueprint_subtitle']['id'] ?? 'Target 2027' }}">{{ $caseStudy['blueprint_subtitle']['en'] ?? 'Target 2027' }}</span>
                                </div>
                            @else
                                <img src="{{ $codingProject->formatted_image_url }}" alt="{{ $cpTitleEn }}" class="project-img" loading="lazy" decoding="async" width="640" height="360">
                            @endif
                            @if($codingProject->year)
                            <div class="project-year-badge">{{ $codingProject->year }}</div>
                            @endif
                        </div>

                        <div class="project-content-new">
                            @if($caseStudy)
                            <div class="project-status-row">
                                <span class="project-status-badge {{ $isUpcoming ? 'project-status-badge--dev' : 'project-status-badge--done' }}"
                                      data-i18n-en="{{ $caseStudy['status']['en'] }}"
                                      data-i18n-id="{{ $caseStudy['status']['id'] }}">{{ $caseStudy['status']['en'] }}</span>
                            </div>
                            @endif

                            <div class="project-header-new">
                                <h3 class="project-title-new" data-i18n-en="{{ $cpTitleEn }}" data-i18n-id="{{ $cpTitleId }}">{{ $cpTitleEn }}</h3>
                                @if($codingProject->category)
                                <span class="project-category" data-i18n-en="{{ $cpCatEn }}" data-i18n-id="{{ $cpCatId }}">{{ $cpCatEn }}</span>
                                @endif
                            </div>

                            @if(!empty($caseStudy['scope']))
                            <p class="project-scope-line"
                               data-i18n-en="{{ $caseStudy['scope']['en'] }}"
                               data-i18n-id="{{ $caseStudy['scope']['id'] }}">{{ $caseStudy['scope']['en'] }}</p>
                            @endif

                            <p class="project-description-new" data-i18n-en="{{ $cpDescEn }}" data-i18n-id="{{ $cpDescId }}">{{ $cpDescEn }}</p>

                            @if(count($techList) > 0)
                            <div class="project-tech-stack">
                                @foreach($techList as $tech)
                                <span class="tech-badge">{{ $tech }}</span>
                                @endforeach
                            </div>
                            @endif

                            <div class="project-card-action-row">
                                <button type="button"
                                        class="project-card-btn"
                                        @if($hasDetail)
                                            data-project-detail-trigger="{{ $codingProject->id }}"
                                            aria-label="Open case study for {{ $cpTitleEn }}"
                                        @else
                                            data-project-quick-trigger
                                            aria-label="Open details for {{ $cpTitleEn }}"
                                        @endif>
                                    <i class="fas {{ $isFlagship ? 'fa-folder-open' : 'fa-eye' }}" aria-hidden="true"></i>
                                    <span data-i18n="{{ $isFlagship ? 'projects.viewCaseStudy' : 'projects.quickView' }}">{{ $isFlagship ? 'View Case Study' : 'View Details' }}</span>
                                </button>

                                @if($codingProject->github_url)
                                    <a href="{{ $codingProject->github_url }}" target="_blank" rel="noopener noreferrer" class="project-card-repo-link" aria-label="View {{ $cpTitleEn }} on GitHub">
                                        <i class="fab fa-github" aria-hidden="true"></i> <span data-i18n="projects.repo">GitHub</span>
                                    </a>
                                @elseif(!empty($caseStudy['repo_note']))
                                    <span class="project-repo-note"
                                          data-i18n-en="{{ $caseStudy['repo_note']['en'] }}"
                                          data-i18n-id="{{ $caseStudy['repo_note']['id'] }}">
                                        <i class="fas fa-lock" aria-hidden="true"></i>
                                        {{ $caseStudy['repo_note']['en'] }}
                                    </span>
                                @endif
                            </div>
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
