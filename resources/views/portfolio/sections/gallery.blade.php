        <section id="gallery" class="gallery-masonry" data-section-reveal>
            <div class="container-fluid px-4">
                <h2 class="section-title-modern">
                    <span class="title-number" data-i18n="gallery.sectionNum">07.</span>
                    <span class="title-text" data-i18n="gallery.sectionTitle">Gallery</span>
                </h2>

                @php
                    $galleryCount = count($projects);
                    $isBentoSeven = $galleryCount === 7;
                @endphp

                <div class="gallery-bento-grid {{ $isBentoSeven ? 'gallery-bento-grid--seven' : '' }}" id="galleryGrid">
                    @forelse($projects as $index => $project)
                    @php
                        $gTitleEn = $project->title;
                        $gTitleId = $project->title_id ?: $project->title;
                        $gDescEn = $project->description;
                        $gDescId = $project->description_id ?: $project->description;
                    @endphp
                    <figure class="gallery-bento-item" data-aos="fade-up" data-aos-delay="{{ $index * 60 }}">
                        <div class="gallery-media-frame">
                            <img src="{{ $project->formatted_image_url }}" alt="{{ $gTitleEn }}" class="gallery-media-img" loading="lazy" decoding="async" width="640" height="480">
                        </div>
                        <figcaption class="gallery-caption-strip">
                            <h3 class="gallery-caption-title" data-i18n-en="{{ $gTitleEn }}" data-i18n-id="{{ $gTitleId }}">{{ $gTitleEn }}</h3>
                            @if($gDescEn)
                            <p class="gallery-caption-desc" data-i18n-en="{{ $gDescEn }}" data-i18n-id="{{ $gDescId }}">{{ $gDescEn }}</p>
                            @endif
                        </figcaption>
                    </figure>
                    @empty
                    <div class="col-12 py-5 text-center empty-state-box">
                        <h5 class="text-white-50 fw-semibold mb-1" data-i18n="gallery.emptyTitle">Photo Gallery Coming Soon</h5>
                        <p class="text-muted small" data-i18n="gallery.emptyDesc">Event, competition, and leadership documentation will be updated shortly.</p>
                    </div>
                    @endforelse
                </div>

                @if($galleryCount > 7)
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
