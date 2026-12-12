        @foreach($codingProjects as $cp)
        @if($cp->projectDetail)
        @php $detail = $cp->projectDetail; @endphp
        <div class="project-detail-overlay" id="projectDetailModal{{ $cp->id }}" role="dialog" aria-modal="true" aria-labelledby="projectDetailTitle{{ $cp->id }}" aria-hidden="true">
            <div class="project-detail-modal" tabindex="-1">
                <button type="button" class="project-detail-close" data-close-modal aria-label="Close {{ $cp->title }} details"><i class="fas fa-times" aria-hidden="true"></i></button>

                <div class="project-detail-header">
                    <div>
                        <h2 class="project-detail-title" id="projectDetailTitle{{ $cp->id }}">{{ $cp->title }}</h2>
                        <div class="project-detail-meta">
                            <span class="project-year-badge">{{ $cp->year }}</span>
                            @if($cp->category)<span class="project-category ms-2">{{ ucfirst($cp->category) }}</span>@endif
                        </div>
                    </div>
                </div>

                <div class="project-detail-tabs" role="tablist" aria-label="{{ $cp->title }} details">
                    <button type="button" class="detail-tab active" id="tab-control-{{ $cp->id }}-overview" role="tab" aria-selected="true" aria-controls="tab-{{ $cp->id }}-overview" data-project-tab="overview">Overview</button>
                    @if($detail->system_architecture)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-architecture" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-architecture" tabindex="-1" data-project-tab="architecture">Architecture</button>@endif
                    @if($detail->database_schema)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-database" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-database" tabindex="-1" data-project-tab="database">Database</button>@endif
                    @if($detail->code_snippets)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-code" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-code" tabindex="-1" data-project-tab="code">Code Snippets</button>@endif
                    @if($detail->technical_specs)<button type="button" class="detail-tab" id="tab-control-{{ $cp->id }}-specs" role="tab" aria-selected="false" aria-controls="tab-{{ $cp->id }}-specs" tabindex="-1" data-project-tab="specs">Tech Specs</button>@endif
                </div>

                <div class="detail-tab-content active" id="tab-{{ $cp->id }}-overview" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-overview">
                    <p class="project-detail-desc">{{ $cp->description }}</p>
                    @if(count($cp->getTechnologiesArray()) > 0)
                    <div class="project-tech-stack mt-3">
                        @foreach($cp->getTechnologiesArray() as $tech)
                        <span class="tech-badge">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="project-links-new mt-3">
                        @if($cp->demo_url)<a href="{{ $cp->demo_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn demo-btn"><i class="fas fa-external-link-alt"></i> Live Demo</a>@endif
                        @if($cp->github_url)<a href="{{ $cp->github_url }}" target="_blank" rel="noopener noreferrer" class="project-link-btn github-btn"><i class="fab fa-github"></i> GitHub</a>@endif
                    </div>
                </div>

                @if($detail->system_architecture)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-architecture" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-architecture" hidden>
                    <div class="architecture-content">
                        <pre class="architecture-text">{{ $detail->system_architecture }}</pre>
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

                @if($detail->technical_specs)
                <div class="detail-tab-content" id="tab-{{ $cp->id }}-specs" role="tabpanel" aria-labelledby="tab-control-{{ $cp->id }}-specs" hidden>
                    <pre class="specs-text">{{ $detail->technical_specs }}</pre>
                </div>
                @endif
            </div>
        </div>
        @endif
        @endforeach
