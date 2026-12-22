        <section id="skills" class="skills-circular" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="skills.sectionNum">03.</span>
                    <span class="title-text" data-i18n="skills.sectionTitle">Skills</span>
                </h2>

                <div class="skills-panels">
                    <div class="skills-panel skills-panel--soft">
                        <div class="skills-panel-header">
                            <div class="skills-panel-heading">
                                <span class="skills-panel-icon" aria-hidden="true">
                                    <i class="fas fa-user-tie"></i>
                                </span>
                                <div>
                                    <h3 class="skills-panel-title" data-i18n="skills.softTitle">Soft Skills &amp; Leadership</h3>
                                    <p class="skills-panel-sub" data-i18n="skills.softSub">Interpersonal &amp; organizational competencies</p>
                                </div>
                            </div>
                            <span class="skills-panel-count" aria-hidden="true">{{ str_pad((string) count($softSkills), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <ul class="skills-list skills-list--clean" role="list">
                            @forelse($softSkills as $skill)
                            <li class="skill-list-item">
                                <span class="skill-item-index" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="skill-row-name" data-i18n-en="{{ $skill->name }}" data-i18n-id="{{ $skill->name_id ?: $skill->name }}">{{ $skill->name }}</span>
                            </li>
                            @empty
                            <li class="skill-empty text-muted" data-i18n="skills.emptySoft">No soft skills available.</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="skills-panel skills-panel--hard">
                        <div class="skills-panel-header">
                            <div class="skills-panel-heading">
                                <span class="skills-panel-icon" aria-hidden="true">
                                    <i class="fas fa-code"></i>
                                </span>
                                <div>
                                    <h3 class="skills-panel-title" data-i18n="skills.hardTitle">Technical &amp; Engineering Stack</h3>
                                    <p class="skills-panel-sub" data-i18n="skills.hardSub">Languages, frameworks &amp; tools</p>
                                </div>
                            </div>
                            <span class="skills-panel-count" aria-hidden="true">{{ str_pad((string) count($hardSkills), 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        @php
                            $skillGroupsDef = [
                                'languages' => ['label' => 'Programming & Markup', 'names' => ['html', 'css', 'javascript', 'php']],
                                'frameworks' => ['label' => 'Frameworks & Libraries', 'names' => ['laravel', 'inertia.js', 'inertia', 'react', 'bootstrap']],
                                'databases' => ['label' => 'Databases & Hosting', 'names' => ['mysql', 'supabase', 'vercel']],
                                'tools' => ['label' => 'Workflow & Tools', 'names' => ['git', 'github', 'laragon', 'vs code', 'figma']],
                                'secondary' => ['label' => 'Creative & Secondary Tools', 'names' => ['blender', 'unity', 'roblox', 'canva']],
                            ];
                            $groupedHardSkills = [];
                            $usedSkillIds = [];
                            foreach ($skillGroupsDef as $groupKey => $groupMeta) {
                                $matched = $hardSkills->filter(static fn ($skill) => in_array(strtolower(trim((string) $skill->name)), $groupMeta['names'], true));
                                if ($matched->isNotEmpty()) {
                                    $groupedHardSkills[$groupKey] = [
                                        'label' => $groupMeta['label'],
                                        'items' => $matched->sortBy(static fn ($skill) => array_search(strtolower(trim((string) $skill->name)), $groupMeta['names'], true))->values(),
                                    ];
                                    foreach ($matched as $m) {
                                        $usedSkillIds[] = $m->id;
                                    }
                                }
                            }
                            $otherSkills = $hardSkills->reject(static fn ($skill) => in_array($skill->id, $usedSkillIds, true))->values();
                            if ($otherSkills->isNotEmpty()) {
                                $groupedHardSkills['other'] = [
                                    'label' => 'Additional Technical Skills',
                                    'items' => $otherSkills,
                                ];
                            }
                        @endphp

                        @if($hardSkills->isEmpty())
                        <ul class="skills-list skills-list--clean" role="list">
                            <li class="skill-empty text-muted" data-i18n="skills.emptyHard">No technical skills available.</li>
                        </ul>
                        @else
                        <div class="skills-groups-stack">
                            @foreach($groupedHardSkills as $groupKey => $group)
                            <div class="skills-group-block {{ $groupKey === 'secondary' ? 'skills-group-block--secondary' : '' }}">
                                <h4 class="skills-group-label" data-i18n="skills.groups.{{ $groupKey }}">{{ $group['label'] }}</h4>
                                <ul class="skills-list skills-list--clean skills-list--grouped" role="list">
                                    @foreach($group['items'] as $skill)
                                    <li class="skill-list-item">
                                        <span class="skill-row-name" data-i18n-en="{{ $skill->name }}" data-i18n-id="{{ $skill->name_id ?: $skill->name }}">{{ $skill->name }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                <div class="skills-panel skills-languages-card">
                    <div class="skills-panel-header">
                        <div class="skills-panel-heading">
                            <span class="skills-panel-icon" aria-hidden="true">
                                <i class="fas fa-language"></i>
                            </span>
                            <div>
                                <h3 class="skills-panel-title" data-i18n="skills.spoken.title">Languages</h3>
                                <p class="skills-panel-sub" data-i18n="skills.spoken.sub">Verified communication languages</p>
                            </div>
                        </div>
                    </div>
                    <ul class="skills-languages-list" role="list">
                        <li class="skills-language-item">
                            <strong data-i18n="skills.spoken.indonesian">Indonesian</strong>
                            <span class="skills-language-level" data-i18n="skills.spoken.indonesianLevel">Native</span>
                        </li>
                        <li class="skills-language-item">
                            <strong data-i18n="skills.spoken.english">English</strong>
                            <span class="skills-language-level" data-i18n="skills.spoken.englishLevel">Basic · TOEIC Certified, 2026</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section id="experience" class="experience-section" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="experience.sectionNum">04.</span>
                    <span class="title-text" data-i18n="experience.sectionTitle">Experience</span>
                </h2>

                <div class="experience-grid-2x2">
                    <div class="experience-card-2x2 timeline-item-h experience-card-featured">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> <span data-i18n="experience.expIntern.year">Jul 2026 - Oct 2026</span></span>
                            <span class="experience-org-badge"><i class="fas fa-briefcase" aria-hidden="true"></i> <span data-i18n="experience.expIntern.org">PT INDI Technology</span></span>
                            <span class="experience-duration-badge" data-i18n="experience.expIntern.duration">4 Months</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.expIntern.role">Fullstack Developer Intern</h3>
                        <p class="experience-desc" data-i18n="experience.expIntern.desc">Four-month production internship delivering web development, internal dashboards, UI prototyping, and quality control.</p>
                        <ul class="experience-highlights">
                            <li data-i18n="experience.expIntern.highlights.h1">Contributed to the redevelopment of the PT INDI Technology company profile website for production use.</li>
                            <li data-i18n="experience.expIntern.highlights.h2">Built an internal digital marketing dashboard consolidating digital ads, social media, and SEM data.</li>
                            <li data-i18n="experience.expIntern.highlights.h3">Designed a UI prototype for external client PT Bolesca Food.</li>
                            <li data-i18n="experience.expIntern.highlights.h4">Performed Quality Control (QC) testing on the ADARO ALAMTRI tournament website.</li>
                        </ul>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2022-2023</span>
                            <span class="experience-org-badge"><i class="fas fa-users" aria-hidden="true"></i> <span data-i18n="experience.exp1.org">OSIS SMPN 15 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp1.role">Vice President</h3>
                        <p class="experience-desc" data-i18n="experience.exp1.desc">Assisted the President in directing council initiatives, managing student welfare programs, and overseeing departmental task forces.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2023-2024</span>
                            <span class="experience-org-badge"><i class="fas fa-users" aria-hidden="true"></i> <span data-i18n="experience.exp2.org">OSIS SMPN 15 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp2.role">Head of Political Affairs</h3>
                        <p class="experience-desc" data-i18n="experience.exp2.desc">Led student civic engagement initiatives and coordinated school democracy programs across student committees.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2024-2025</span>
                            <span class="experience-org-badge"><i class="fas fa-university" aria-hidden="true"></i> <span data-i18n="experience.exp3.org">MPK SMKN 1 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp3.role">Member, Commission B</h3>
                        <p class="experience-desc" data-i18n="experience.exp3.desc">Executed legislative oversight, strategic program planning, and student aspiration governance.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2025-2026</span>
                            <span class="experience-org-badge"><i class="fas fa-award" aria-hidden="true"></i> <span data-i18n="experience.exp4.org">MPK SMKN 1 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp4.role">Member, Commission B</h3>
                        <p class="experience-desc" data-i18n="experience.exp4.desc">Continued legislative oversight for a second term, mentoring junior delegates and reviewing student program effectiveness.</p>
                    </div>
                </div>
            </div>
        </section>
