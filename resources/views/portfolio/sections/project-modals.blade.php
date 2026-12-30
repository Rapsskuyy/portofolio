        @php
            $caseStudies = config('project-case-studies', []);
        @endphp

        @foreach($codingProjects as $cp)
        @if($cp->projectDetail)
        @php
            $detail = $cp->projectDetail;
            $cpTitleEn = $cp->title;
            $cpTitleId = $cp->title_id ?: $cp->title;
            $cpDescEn = $cp->description;
            $cpDescId = $cp->description_id ?: $cp->description;
            $cpCatEn = ucfirst((string) $cp->category);
            $cpCatId = $cp->category_id ? ucfirst((string) $cp->category_id) : $cpCatEn;
            $archEn = $detail->system_architecture ?: $detail->system_architecture_id;
            $archId = $detail->system_architecture_id ?: $detail->system_architecture;
            $specsEn = $detail->technical_specs ?: $detail->technical_specs_id;
            $specsId = $detail->technical_specs_id ?: $detail->technical_specs;
            $caseStudy = null;
            $normalizedTitleKey = strtolower(trim($cpTitleEn));
            foreach ($caseStudies as $csKey => $csCandidate) {
                $aliases = $csCandidate['aliases'] ?? [$csKey];
                if (in_array($normalizedTitleKey, $aliases, true)) {
                    $caseStudy = $csCandidate;
                    break;
                }
            }
            $modalTechList = !empty($caseStudy['stack_override']) ? $caseStudy['stack_override'] : $cp->getTechnologiesArray();
            $hasImpactTab = !empty($caseStudy['metrics']) || !empty($caseStudy['challenge']) || !empty($caseStudy['lesson']);
            $isUpcoming = !empty($caseStudy['is_upcoming']);
            $screenshots = $caseStudy['screenshots'] ?? [];
        @endphp
        <div class="project-detail-overlay" id="projectDetailModal{{ $cp->id }}" role="dialog" aria-modal="true" aria-labelledby="projectDetailTitle{{ $cp->id }}" aria-hidden="true">
            <div class="project-detail-modal" tabindex="-1">
                <button type="button" class="project-detail-close" data-close-modal aria-label="Close {{ $cpTitleEn }} details"><i class="fas fa-times" aria-hidden="true"></i></button>

                <div class="project-detail-header">
                    <div>
                        @if($caseStudy)
                        <div class="project-status-row mb-2">
                            <span class="project-status-badge {{ $isUpcoming ? 'project-status-badge--dev' : 'project-status-badge--done' }}"
                                  data-i18n-en="{{ $caseStudy['status']['en'] }}"
                                  data-i18n-id="{{ $caseStudy['status']['id'] }}">{{ $caseStudy['status']['en'] }}</span>
                        </div>
                        @endif
                        <h2 class="project-detail-title" id="projectDetailTitle{{ $cp->id }}" data-i18n-en="{{ $cpTitleEn }}" data-i18n-id="{{ $cpTitleId }}">{{ $cpTitleEn }}</h2>
                        <div class="project-detail-meta">
                            @if($cp->year)<span class="project-year-badge">{{ $cp->year }}</span>@endif
                            @if($cp->category)<span class="project-category" data-i18n-en="{{ $cpCatEn }}" data-i18n-id="{{ $cpCatId }}">{{ $cpCatEn }}</span>@endif
                            @if(!empty($caseStudy['scope']))
                            <span class="project-modal-scope" data-i18n-en="{{ $caseStudy['scope']['en'] }}" data-i18n-id="{{ $caseStudy['scope']['id'] }}">{{ $caseStudy['scope']['en'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="project-detail-tabs" role="tablist" aria-label="{{ $cpTitleEn }} details">
                    <button type="button" class="detail-tab active" id="tab-control-{{ $cp->id }}-overview" role="tab" aria-selected="true" aria-controls="tab-{{ $cp->id }}-overview" data-project-tab="overview" data-i18n="projects.modal.overview">Overview</button>
                    @if($hasImpactTab)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-impact" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-impact" tabindex="-1" data-project-tab="impact" data-i18n="projects.modal.impact">Impact &amp; Story</button>@endif
                    @if($archEn)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-architecture" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-architecture" tabindex="-1" data-project-tab="architecture" data-i18n="projects.modal.architecture">Architecture</button>@endif
                    @if($detail->database_schema)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-database" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-database" tabindex="-1" data-project-tab="database" data-i18n="projects.modal.database">Database</button>@endif
                    @if($detail->code_snippets)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-code" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-code" tabindex="-1" data-project-tab="code" data-i18n="projects.modal.code">Code Snippets</button>@endif
                    @if($specsEn)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-specs" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-specs" tabindex="-1" data-project-tab="specs" data-i18n="projects.modal.specs">Tech Specs</button>@endif
                </div>

                <div class="detail-tab-content active" id="tab-{{ $cp->id }}-overview" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-overview">
                    @php
                        $overviewTextEn = $cpDescEn;
                        $overviewTextId = $cpDescId;
                        if ($caseStudy && !empty($caseStudy['overview_override']) && !str_contains(strtolower($cpDescEn), 'excel') && !str_contains(strtolower($cpDescEn), '1,200')) {
                            $overviewTextEn = $caseStudy['overview_override']['en'];
                            $overviewTextId = $caseStudy['overview_override']['id'];
                        }
                    @endphp
                    <p class="project-detail-desc" data-i18n-en="{{ $overviewTextEn }}" data-i18n-id="{{ $overviewTextId }}">{{ $overviewTextEn }}</p>
                    @if(!empty($caseStudy['challenge']))
                    <div class="case-study-callout mt-3">
                        <h3 class="case-study-callout-title"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i> <span data-i18n="projects.modal.challengeTitle">Key Challenge</span></h3>
                        <p data-i18n-en="{{ $caseStudy['challenge']['en'].' '.$caseStudy['resolution']['en'] }}" data-i18n-id="{{ $caseStudy['challenge']['id'].' '.$caseStudy['resolution']['id'] }}">{{ $caseStudy['challenge']['en'] }} {{ $caseStudy['resolution']['en'] }}</p>
                    </div>
                    @endif

                    @if(count($modalTechList) > 0)
                    <div class="project-tech-stack mt-3">
                        @foreach($modalTechList as $tech)
                        <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif

                    @if(count($screenshots) > 0)
                    <div class="case-study-section mt-4">
                        <h3 class="case-study-heading" data-i18n="projects.modal.screenshotsTitle">Screenshots</h3>
                        <div class="case-study-media-grid">
                            @foreach($screenshots as $shot)
                            <figure class="case-study-media-figure">
                                <img src="{{ asset($shot['src']) }}"
                                     alt="{{ $shot['alt_en'] }}"
                                     data-i18n-alt-en="{{ $shot['alt_en'] }}"
                                     data-i18n-alt-id="{{ $shot['alt_id'] }}"
                                     loading="lazy"
                                     decoding="async"
                                     width="960"
                                     height="540">
                                <figcaption data-i18n-en="{{ $shot['caption_en'] }}" data-i18n-id="{{ $shot['caption_id'] }}">{{ $shot['caption_en'] }}</figcaption>
                            </figure>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="project-links-new mt-4">
                        @if($cp->demo_url)
                        <a href="{{ $cp->demo_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn demo-btn">
                            <i class="fas fa-external-link-alt" aria-hidden="true"></i> <span data-i18n="projects.liveDemo">Live Demo</span>
                        </a>
                        @endif
                        @if($cp->github_url)
                        <a href="{{ $cp->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn">
                            <i class="fab fa-github" aria-hidden="true"></i> <span data-i18n="projects.modal.viewGithub">View on GitHub</span>
                        </a>
                        @elseif(!empty($caseStudy['repo_note']))
                        <span class="project-repo-note project-repo-note--modal">
                            <i class="fas fa-lock" aria-hidden="true"></i>
                            <span data-i18n-en="{{ $caseStudy['repo_note']['en'] }}" data-i18n-id="{{ $caseStudy['repo_note']['id'] }}">{{ $caseStudy['repo_note']['en'] }}</span>
                        </span>
                        @endif
                    </div>
                </div>

                @if($hasImpactTab)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-impact" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-impact" hidden>
                    @if(!empty($caseStudy['metrics']))
                    <h3 class="case-study-heading" data-i18n="projects.modal.metricsTitle">Measured Impact</h3>
                    <div class="case-study-metrics">
                        @foreach($caseStudy['metrics'] as $metric)
                        <div class="case-study-metric-card">
                            <strong class="case-study-metric-value">{{ $metric['value'] }}</strong>
                            <span class="case-study-metric-label" data-i18n-en="{{ $metric['label_en'] }}" data-i18n-id="{{ $metric['label_id'] }}">{{ $metric['label_en'] }}</span>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if(!empty($caseStudy['challenge']))
                    <div class="case-study-callout">
                        <h3 class="case-study-callout-title"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i> <span data-i18n="projects.modal.challengeTitle">Technical Challenge</span></h3>
                        <p data-i18n-en="{{ $caseStudy['challenge']['en'] }}" data-i18n-id="{{ $caseStudy['challenge']['id'] }}">{{ $caseStudy['challenge']['en'] }}</p>
                    </div>
                    @endif

                    @if(!empty($caseStudy['resolution']))
                    <div class="case-study-callout case-study-callout--resolution">
                        <h3 class="case-study-callout-title"><i class="fas fa-wrench" aria-hidden="true"></i> <span data-i18n="projects.modal.resolutionTitle">Resolution</span></h3>
                        <p data-i18n-en="{{ $caseStudy['resolution']['en'] }}" data-i18n-id="{{ $caseStudy['resolution']['id'] }}">{{ $caseStudy['resolution']['en'] }}</p>
                    </div>
                    @endif

                    @if(!empty($caseStudy['lesson']))
                    <div class="case-study-callout case-study-callout--lesson">
                        <h3 class="case-study-callout-title"><i class="fas fa-lightbulb" aria-hidden="true"></i> <span data-i18n="projects.modal.lessonTitle">Lesson Learned</span></h3>
                        <p data-i18n-en="{{ $caseStudy['lesson']['en'] }}" data-i18n-id="{{ $caseStudy['lesson']['id'] }}">{{ $caseStudy['lesson']['en'] }}</p>
                    </div>
                    @endif
                </div>
                @endif

                @if($archEn)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-architecture" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-architecture" hidden>
                    <div class="architecture-content">
                        <pre class="architecture-text" data-i18n-en="{{ $archEn }}" data-i18n-id="{{ $archId }}">{{ $archEn }}</pre>
                    </div>
                </div>
                @endif

                @if($detail->database_schema)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-database" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-database" hidden>
                    @php $schemas = is_array($detail->database_schema) ? $detail->database_schema : json_decode($detail->database_schema, true); @endphp
                    <div class="database-schema">
                        @foreach($schemas ?? [] as $schema)
                        @if(!empty($schema['table']))
                        <div class="schema-table">
                            <div class="schema-table-header"><i class="fas fa-table me-2" aria-hidden="true"></i>{{ $schema['table'] }}</div>
                            <div class="schema-columns">
                                @foreach(explode(',', $schema['columns'] ?? '') as $col)
                                <span class="schema-col">{{ trim($col) }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif

                @if($detail->code_snippets)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-code" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-code" hidden>
                    @php $snippets = is_array($detail->code_snippets) ? $detail->code_snippets : json_decode($detail->code_snippets, true); @endphp
                    @foreach($snippets ?? [] as $snippet)
                    @if(!empty($snippet['code']))
                    <div class="code-snippet-block">
                        <div class="snippet-header">
                            <span class="snippet-title">{{ $snippet['title'] ?? 'Code Snippet' }}</span>
                            <span class="snippet-lang">{{ strtoupper($snippet['language'] ?? 'CODE') }}</span>
                        </div>
                        <pre class="snippet-code"><code>{{ $snippet['code'] }}</code></pre>
                    </div>
                    @endif
                    @endforeach
                </div>
                @endif

                @if($specsEn)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-specs" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-specs" hidden>
                    <pre class="specs-text" data-i18n-en="{{ $specsEn }}" data-i18n-id="{{ $specsId }}">{{ $specsEn }}</pre>
                </div>
                @endif
            </div>
        </div>
        @endif
        @endforeach

        <div class="project-detail-overlay" id="projectQuickModal" role="dialog" aria-modal="true" aria-labelledby="projectQuickTitle" aria-hidden="true">
            <div class="project-detail-modal" tabindex="-1">
                <button type="button" class="project-detail-close" data-close-modal aria-label="Close project details"><i class="fas fa-times" aria-hidden="true"></i></button>
                <div class="project-detail-header">
                    <div>
                        <h2 class="project-detail-title" id="projectQuickTitle">Project</h2>
                        <div class="project-detail-meta">
                            <span class="project-year-badge" id="projectQuickYear"></span>
                            <span class="project-category" id="projectQuickCategory"></span>
                        </div>
                    </div>
                </div>
                <div class="project-quick-image-wrap" id="projectQuickImageWrap" hidden>
                    <img id="projectQuickImage" alt="" loading="eager" decoding="async">
                </div>
                <p class="project-detail-desc mt-3" id="projectQuickDesc"></p>
                <div class="project-tech-stack mt-3" id="projectQuickTech"></div>
                <div class="project-links-new mt-4" id="projectQuickLinks">
                    <a id="projectQuickDemo" target="_blank" rel="noopener noreferrer" class="project-link-btn demo-btn" hidden>
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i> <span data-i18n="projects.liveDemo">Live Demo</span>
                    </a>
                    <a id="projectQuickGithub" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn" hidden>
                        <i class="fab fa-github" aria-hidden="true"></i> <span data-i18n="projects.modal.viewGithub">View on GitHub</span>
                    </a>
                </div>
            </div>
        </div>
