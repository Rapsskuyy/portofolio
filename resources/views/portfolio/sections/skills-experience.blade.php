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

                    @php
                        $skillStackConfig = config('skills-stack', []);
                        $aliasMap = ['inertia' => 'inertia.js'];
                        $dbHardByKey = [];
                        foreach ($hardSkills as $skill) {
                            $rawKey = strtolower(trim((string) $skill->name));
                            $normalized = $aliasMap[$rawKey] ?? $rawKey;
                            $dbHardByKey[$normalized] = [
                                'en' => $skill->name,
                                'id' => $skill->name_id ?: $skill->name,
                            ];
                        }

                        $groupedHardSkills = [];
                        $usedKeys = [];
                        $totalRenderedHardSkills = 0;

                        foreach ($skillStackConfig as $groupKey => $groupMeta) {
                            $items = [];
                            foreach ($groupMeta['items'] as $itemName) {
                                $key = strtolower(trim($itemName));
                                $entry = $dbHardByKey[$key] ?? ['en' => $itemName, 'id' => $itemName];
                                $items[] = $entry;
                                $usedKeys[$key] = true;
                            }
                            if (count($items) > 0) {
                                $groupedHardSkills[$groupKey] = [
                                    'label' => $groupMeta['label'],
                                    'items' => $items,
                                ];
                                $totalRenderedHardSkills += count($items);
                            }
                        }

                        // Include any custom admin hard skills not in baseline (skip combined HTML/CSS).
                        $skipLegacy = isset($usedKeys['html']) && isset($usedKeys['css']) ? ['html/css'] : [];
                        $extraItems = [];
                        foreach ($dbHardByKey as $key => $entry) {
                            if (isset($usedKeys[$key]) || in_array($key, $skipLegacy, true)) {
                                continue;
                            }
                            $extraItems[] = $entry;
                        }
                        if (count($extraItems) > 0) {
                            $groupedHardSkills['other'] = [
                                'label' => 'Additional Technical Skills',
                                'items' => $extraItems,
                            ];
                            $totalRenderedHardSkills += count($extraItems);
                        }
                    @endphp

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
                            <span class="skills-panel-count" aria-hidden="true">{{ str_pad((string) $totalRenderedHardSkills, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="skills-groups-stack">
                            @foreach($groupedHardSkills as $groupKey => $group)
                            <div class="skills-group-block {{ $groupKey === 'secondary' ? 'skills-group-block--secondary' : '' }}">
                                <h4 class="skills-group-label" data-i18n="skills.groups.{{ $groupKey }}">{{ $group['label'] }}</h4>
                                <ul class="skills-list skills-list--clean skills-list--grouped" role="list">
                                    @foreach($group['items'] as $skill)
                                    <li class="skill-list-item">
                                        <span class="skill-row-name" data-i18n-en="{{ $skill['en'] }}" data-i18n-id="{{ $skill['id'] }}">{{ $skill['en'] }}</span>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                        </div>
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
                    <ul class="lang-rows" role="list">
                        <li class="lang-row">
                            <span class="lang-row-name" data-i18n="skills.spoken.indonesian">Indonesian</span>
                            <div class="lang-row-detail">
                                <span class="lang-badge" data-i18n="skills.spoken.indonesianLevel">Native</span>
                            </div>
                        </li>
                        <li class="lang-row">
                            <span class="lang-row-name" data-i18n="skills.spoken.english">English</span>
                            <div class="lang-row-detail">
                                <div class="lang-row-top">
                                    <span class="lang-badge lang-badge--accent" data-i18n="skills.spoken.englishBadge">TOEIC 485/990</span>
                                    <span class="lang-badge" data-i18n="skills.spoken.englishCefr">Basic / A2</span>
                                    <span class="lang-row-meta" data-i18n="skills.spoken.englishMeta">Listening 335 · Reading 150 · Jul 2026</span>
                                </div>
                                <span class="lang-row-note" data-i18n="skills.spoken.englishNote">Preparing for IELTS/TOEFL for 2027 intake</span>
                            </div>
                            <a href="{{ asset('images/achievements/toeic-2026-redacted.webp') }}" target="_blank" rel="noopener noreferrer" class="skills-language-cert-link">
                                <i class="fas fa-file-alt" aria-hidden="true"></i>
                                <span data-i18n="skills.spoken.viewCert">View Certificate</span>
                            </a>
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
                        <p class="experience-desc" data-i18n="experience.expIntern.desc">Completed a 4-month industry internship at PT INDI Technology across web development, internal dashboards, UI prototyping, and quality control.</p>
                        <ul class="experience-deliverables">
                            <li data-i18n="experience.expIntern.deliverables.d1">Contributed to the redevelopment of the PT INDI Technology company profile website for production use.</li>
                            <li data-i18n="experience.expIntern.deliverables.d2">Built an internal digital marketing dashboard enabling staff to consolidate digital ads, social media, and SEM data.</li>
                            <li data-i18n="experience.expIntern.deliverables.d3">Designed a UI prototype for external client PT Bolesca Food.</li>
                            <li data-i18n="experience.expIntern.deliverables.d4">Performed Quality Control (QC) testing on the ADARO ALAMTRI tournament website.</li>
                        </ul>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> <span data-i18n="experience.mpk.year">2024-2026 (2 Terms)</span></span>
                            <span class="experience-org-badge"><i class="fas fa-university" aria-hidden="true"></i> <span data-i18n="experience.mpk.org">MPK SMKN 1 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.mpk.role">Student Representative Council (MPK)</h3>
                        <div class="experience-terms-list">
                            <div class="experience-term-item">
                                <span class="experience-term-period" data-i18n="experience.mpk.term1Year">2024-2025</span>
                                <strong class="experience-term-role" data-i18n="experience.mpk.term1Role">Member, Commission B</strong>
                                <p class="experience-term-desc" data-i18n="experience.mpk.term1Desc">Legislative oversight, strategic program planning, and student aspiration governance.</p>
                            </div>
                            <div class="experience-term-item">
                                <span class="experience-term-period" data-i18n="experience.mpk.term2Year">2025-2026</span>
                                <strong class="experience-term-role" data-i18n="experience.mpk.term2Role">Member, Commission B &amp; Organizing Chairman, Plenary Assembly 2025</strong>
                                <p class="experience-term-desc" data-i18n="experience.mpk.term2Desc">Second-term oversight, mentoring junior delegates, and leading quarterly council evaluations.</p>
                            </div>
                        </div>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> <span data-i18n="experience.osis.year">2022-2024 (2 Terms)</span></span>
                            <span class="experience-org-badge"><i class="fas fa-users" aria-hidden="true"></i> <span data-i18n="experience.osis.org">OSIS SMPN 15 Depok</span></span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.osis.role">Student Council (OSIS)</h3>
                        <div class="experience-terms-list">
                            <div class="experience-term-item">
                                <span class="experience-term-period" data-i18n="experience.osis.term1Year">2022-2023</span>
                                <strong class="experience-term-role" data-i18n="experience.osis.term1Role">Vice President</strong>
                                <p class="experience-term-desc" data-i18n="experience.osis.term1Desc">Co-led internal council coordination, student welfare programs, and departmental task forces.</p>
                            </div>
                            <div class="experience-term-item">
                                <span class="experience-term-period" data-i18n="experience.osis.term2Year">2023-2024</span>
                                <strong class="experience-term-role" data-i18n="experience.osis.term2Role">Head of Political Affairs</strong>
                                <p class="experience-term-desc" data-i18n="experience.osis.term2Desc">Led student civic engagement initiatives and school democracy programs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
