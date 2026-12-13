        <section id="skills" class="skills-circular" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="skills.sectionNum">03.</span>
                    <span class="title-text" data-i18n="skills.sectionTitle">Skills</span>
                </h2>

                <div class="skills-panels">
                    <div class="skills-panel skills-panel--soft">
                        <div class="skills-panel-header">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                            <div>
                                <h3 class="skills-panel-title" data-i18n="skills.softTitle">Soft Skills &amp; Leadership</h3>
                                <p class="skills-panel-sub" data-i18n="skills.softSub">Interpersonal &amp; organizational competencies</p>
                            </div>
                        </div>
                        <ul class="skills-list" role="list">
                            @forelse($softSkills as $skill)
                            <li class="skill-row">
                                <div class="skill-row-meta">
                                    <span class="skill-row-name">{{ $skill->name }}</span>
                                </div>
                                <div class="skill-bar-track">
                                    <div class="skill-bar-fill"
                                         data-percent="{{ $skill->proficiency }}"
                                         role="progressbar"
                                         aria-valuenow="{{ $skill->proficiency }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         aria-label="{{ $skill->name }}: {{ $skill->proficiency }}%"></div>
                                </div>
                            </li>
                            @empty
                            <li class="skill-empty text-muted">No soft skills available</li>
                            @endforelse
                        </ul>
                    </div>

                    <div class="skills-panel skills-panel--hard">
                        <div class="skills-panel-header">
                            <i class="fas fa-code" aria-hidden="true"></i>
                            <div>
                                <h3 class="skills-panel-title" data-i18n="skills.hardTitle">Technical &amp; Engineering Stack</h3>
                                <p class="skills-panel-sub" data-i18n="skills.hardSub">Languages, frameworks &amp; tools</p>
                            </div>
                        </div>
                        <ul class="skills-list" role="list">
                            @forelse($hardSkills as $skill)
                            <li class="skill-row">
                                <div class="skill-row-meta">
                                    <span class="skill-row-name">{{ $skill->name }}</span>
                                </div>
                                <div class="skill-bar-track">
                                    <div class="skill-bar-fill"
                                         data-percent="{{ $skill->proficiency }}"
                                         role="progressbar"
                                         aria-valuenow="{{ $skill->proficiency }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         aria-label="{{ $skill->name }}: {{ $skill->proficiency }}%"></div>
                                </div>
                            </li>
                            @empty
                            <li class="skill-empty text-muted">No technical skills available</li>
                            @endforelse
                        </ul>
                    </div>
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
                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2025</span>
                            <span class="experience-org-badge"><i class="fas fa-briefcase" aria-hidden="true"></i> PT INDI Technology</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.expIntern.role">Full Stack Developer Intern</h3>
                        <p class="experience-desc" data-i18n="experience.expIntern.desc">Built client-side and server-side web application features in a production engineering team alongside mentors and peers.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2022-2023</span>
                            <span class="experience-org-badge"><i class="fas fa-users" aria-hidden="true"></i> SMP Student Council (OSIS)</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp1.role">Political & Civic Affairs Commission Member</h3>
                        <p class="experience-desc" data-i18n="experience.exp1.desc">Organized student social and civic engagement programs, fostering school community participation.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2023-2024</span>
                            <span class="experience-org-badge"><i class="fas fa-users" aria-hidden="true"></i> SMP Student Council (OSIS)</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp2.role">Vice President II</h3>
                        <p class="experience-desc" data-i18n="experience.exp2.desc">Assisted the President in directing council initiatives, managing student welfare programs, and overseeing departmental task forces.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2024-2025</span>
                            <span class="experience-org-badge"><i class="fas fa-university" aria-hidden="true"></i> MPK SMKN 1 Depok</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp3.role">Commission B Member</h3>
                        <p class="experience-desc" data-i18n="experience.exp3.desc">Executed legislative oversight, strategic program planning, and student aspiration governance.</p>
                    </div>

                    <div class="experience-card-2x2 timeline-item-h">
                        <div class="experience-meta-row">
                            <span class="experience-year-badge"><i class="fas fa-calendar-alt" aria-hidden="true"></i> 2025-2026</span>
                            <span class="experience-org-badge"><i class="fas fa-award" aria-hidden="true"></i> MPK SMKN 1 Depok</span>
                        </div>
                        <h3 class="experience-title" data-i18n="experience.exp4.role">Senior Member, Commission B</h3>
                        <p class="experience-desc" data-i18n="experience.exp4.desc">Exercising sustained leadership, mentoring junior council delegates, and auditing student body program effectiveness.</p>
                    </div>
                </div>
            </div>
        </section>
