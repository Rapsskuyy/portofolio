        <section id="gallery" class="gallery-masonry" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="gallery.sectionNum">07.</span>
                    <span class="title-text" data-i18n="gallery.sectionTitle">Gallery</span>
                </h2>

                <div class="masonry-grid" id="galleryGrid">
                    @forelse($projects as $index => $project)
                    @php
                        $gTitleEn = $project->title;
                        $gTitleId = $project->title_id ?: $project->title;
                        $gDescEn = $project->description;
                        $gDescId = $project->description_id ?: $project->description;
                    @endphp
                    <div class="masonry-item" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="project-card-modern" data-gallery-card tabindex="0" role="button" aria-expanded="false" aria-label="Show caption for {{ $gTitleEn }}">
                            <div class="project-image-wrapper">
                                <img src="{{ $project->formatted_image_url }}" alt="{{ $gTitleEn }}" class="project-image" loading="lazy" decoding="async" width="640" height="480">
                                <div class="project-overlay">
                                    <div class="project-info">
                                        <h3 class="project-title" data-i18n-en="{{ $gTitleEn }}" data-i18n-id="{{ $gTitleId }}">{{ $gTitleEn }}</h3>
                                        <p class="project-description" data-i18n-en="{{ $gDescEn }}" data-i18n-id="{{ $gDescId }}">{{ $gDescEn }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 py-5 text-center empty-state-box">
                        <div class="empty-icon-wrapper mb-3">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-muted opacity-50 ms-auto me-auto d-block">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                        </div>
                        <h5 class="text-white-50 fw-semibold mb-1" data-i18n="gallery.emptyTitle">Photo Gallery Coming Soon</h5>
                        <p class="text-muted small" data-i18n="gallery.emptyDesc">Event, competition, and leadership documentation will be updated shortly.</p>
                    </div>
                    @endforelse
                </div>

                @if(count($projects) > 2)
                <div class="expand-controls-wrapper d-none" id="galleryExpandControls">
                    <button type="button" class="btn-expand-toggle" id="galleryExpandBtn" aria-expanded="false" aria-controls="galleryGrid">
                        <span class="btn-expand-text" data-i18n="gallery.viewMore">View More</span>
                        <span class="btn-expand-badge d-none" id="galleryExpandBadge"></span>
                        <i class="fas fa-chevron-down btn-expand-icon" aria-hidden="true"></i>
                    </button>
                </div>
                @endif
            </div>
        </section>
