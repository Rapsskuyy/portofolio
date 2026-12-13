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
        @endphp
        <div class="project-detail-overlay" id="projectDetailModal{{ $cp->id }}" role="dialog" aria-modal="true" aria-labelledby="projectDetailTitle{{ $cp->id }}" aria-hidden="true">
            <div class="project-detail-modal" tabindex="-1">
                <button type="button" class="project-detail-close" data-close-modal aria-label="Close {{ $cpTitleEn }} details"><i class="fas fa-times" aria-hidden="true"></i></button>

                <div class="project-detail-header">
                    <div>
                        <h2 class="project-detail-title" id="projectDetailTitle{{ $cp->id }}" data-i18n-en="{{ $cpTitleEn }}" data-i18n-id="{{ $cpTitleId }}">{{ $cpTitleEn }}</h2>
                        <div class="project-detail-meta">
                            <span class="project-year-badge">{{ $cp->year }}</span>
                            @if($cp->category)<span class="project-category ms-2" data-i18n-en="{{ $cpCatEn }}" data-i18n-id="{{ $cpCatId }}">{{ $cpCatEn }}</span>@endif
                        </div>
                    </div>
                </div>

                <div class="project-detail-tabs" role="tablist" aria-label="{{ $cpTitleEn }} details">
                    <button type="button" class="detail-tab active" id="tab-control-{{ $cp->id }}-overview" role="tab" aria-selected="true" aria-controls="tab-{{ $cp->id }}-overview" data-project-tab="overview" data-i18n="projects.modal.overview">Overview</button>
                    @if($archEn)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-architecture" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-architecture" tabindex="-1" data-project-tab="architecture" data-i18n="projects.modal.architecture">Architecture</button>@endif
                    @if($detail->database_schema)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-database" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-database" tabindex="-1" data-project-tab="database" data-i18n="projects.modal.database">Database</button>@endif
                    @if($detail->code_snippets)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-code" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-code" tabindex="-1" data-project-tab="code" data-i18n="projects.modal.code">Code Snippets</button>@endif
                    @if($specsEn)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-specs" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-specs" tabindex="-1" data-project-tab="specs" data-i18n="projects.modal.specs">Tech Specs</button>@endif
                </div>

                <div class="detail-tab-content active" id="tab-{{ $cp->id }}-overview" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-overview">
                    <p class="project-detail-desc" data-i18n-en="{{ $cpDescEn }}" data-i18n-id="{{ $cpDescId }}">{{ $cpDescEn }}</p>
                    @if(count($cp->getTechnologiesArray()) > 0)
                    <div class="project-tech-stack mt-3">
                        @foreach($cp->getTechnologiesArray() as $tech)
                        <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="project-links-new mt-3">
                        @if($cp->demo_url)<a href="{{ $cp->demo_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn demo-btn"><i class="fas fa-external-link-alt"></i> <span data-i18n="projects.liveDemo">Live Demo</span></a>@endif
                        @if($cp->github_url)<a href="{{ $cp->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn"><i class="fab fa-github"></i> GitHub</a>@endif
                    </div>
                </div>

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
                        @foreach($schemas as $schema)
                        @if(!empty($schema['table']))
                        <div class="schema-table">
                            <div class="schema-table-header"><i class="fas fa-table me-2"></i>{{ $schema['table'] }}</div>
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
                    @foreach($snippets as $snippet)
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
