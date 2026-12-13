@extends('layouts.portfolio')

@section('title', 'Connect - Raffa Nur Musyaffa')

@section('content')
<div class="site-container">

    <section id="blog" class="gb-section">
        <p class="section-label" data-i18n="connect.blogLabel">01 / Blog</p>
        <h1 class="section-title" data-i18n="connect.blogTitle">Blog &amp; Technical Notes</h1>
        <p class="gb-lead" data-i18n="connect.blogLead">Short articles on software engineering concepts and projects I am currently building.</p>

        @if($posts->count() > 0)
            <div class="blog-grid">
                @foreach($posts->take(6) as $post)
                    @php
                        $pTitleEn = $post->title;
                        $pTitleId = $post->title_id ?: $post->title;
                        $pCatEn = $post->category;
                        $pCatId = $post->category_id ?: $post->category;
                        $pExcerptEn = $post->excerpt;
                        $pExcerptId = $post->excerpt_id;
                    @endphp
                    <article class="blog-card" onclick="openBlogModal({{ $post->id }})" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openBlogModal({{ $post->id }});}">
                        <div class="blog-card-body">
                            <div class="blog-meta">
                                @if($pCatEn)
                                    <span class="blog-category" data-i18n-en="{{ $pCatEn }}" data-i18n-id="{{ $pCatId }}">{{ $pCatEn }}</span>
                                @endif
                                <span class="blog-date">{{ $post->created_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="blog-title" data-i18n-en="{{ $pTitleEn }}" data-i18n-id="{{ $pTitleId }}">{{ $pTitleEn }}</h2>
                            <p class="blog-excerpt" data-i18n-en="{{ $pExcerptEn }}" data-i18n-id="{{ $pExcerptId }}">{{ $pExcerptEn }}</p>
                        </div>
                        <div class="blog-card-footer">
                            <span class="blog-read-more" data-i18n="connect.readMore">Read more &rarr;</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="gb-empty">
                <strong data-i18n="connect.blogEmptyTitle">No articles published yet</strong>
                <span data-i18n="connect.blogEmptyDesc">New technical notes and articles are being prepared.</span>
            </div>
        @endif
    </section>

    <section id="testimonials" class="gb-section">
        <p class="section-label" data-i18n="connect.testimonialsLabel">02 / Testimonials</p>
        <h2 class="section-title" data-i18n="connect.testimonialsTitle">Testimonials</h2>

        @if($testimonials->count() > 0)
            <div class="gb-testimonials">
                @foreach($testimonials as $testimonial)
                    <figure class="gb-card">
                        <div class="gb-stars" role="img" aria-label="Rating {{ $testimonial->rating }} of 5">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $testimonial->rating ? 'is-on' : '' }}" aria-hidden="true">&#9733;</span>
                            @endfor
                        </div>
                        <blockquote class="gb-quote">{{ $testimonial->message }}</blockquote>
                        <figcaption class="gb-author">
                            <span class="gb-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($testimonial->name, 0, 1)) }}</span>
                            <span>
                                <strong>{{ $testimonial->name }}</strong>
                                @if($testimonial->position)
                                    <small>{{ $testimonial->position }}</small>
                                @endif
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @else
            <div class="gb-empty">
                <strong data-i18n="connect.testimonialsEmptyTitle">No testimonials yet</strong>
                <span data-i18n="connect.testimonialsEmptyDesc">Be the first to share your experience collaborating with me.</span>
            </div>
        @endif

        <div class="gb-panel">
            <h3 class="gb-panel-title" data-i18n="connect.shareTitle">Share Your Experience</h3>
            <form action="{{ route('public-api.testimonials.store') }}" method="POST" class="gb-form" data-public-form>
                @csrf
                <div class="gb-hp" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="gb-form-row">
                    <label class="gb-field">
                        <span data-i18n="connect.fieldName">Name *</span>
                        <input type="text" name="name" class="gb-input" required maxlength="100" autocomplete="name" value="{{ old('name') }}">
                    </label>
                    <label class="gb-field">
                        <span data-i18n="connect.fieldEmail">Email *</span>
                        <input type="email" name="email" class="gb-input" required maxlength="100" autocomplete="email" value="{{ old('email') }}">
                    </label>
                </div>
                <label class="gb-field">
                    <span data-i18n="connect.fieldPosition">Role / Position</span>
                    <input type="text" name="position" class="gb-input" maxlength="100" placeholder="e.g. Teacher, Mentor, Teammate" data-i18n-placeholder="connect.fieldPositionPh" value="{{ old('position') }}">
                </label>
                <label class="gb-field">
                    <span data-i18n="connect.fieldTestimonial">Testimonial *</span>
                    <textarea name="message" class="gb-input" rows="4" required minlength="10" maxlength="1000">{{ old('message') }}</textarea>
                </label>
                <label class="gb-field">
                    <span data-i18n="connect.fieldRating">Rating *</span>
                    <select name="rating" class="gb-input" required>
                        <option value="" data-i18n="connect.ratingSelect">Select rating</option>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Good</option>
                        <option value="3">3 - Average</option>
                        <option value="2">2 - Below Average</option>
                        <option value="1">1 - Poor</option>
                    </select>
                </label>
                <button type="submit" class="btn-primary gb-submit" data-i18n="connect.submitTestimonial">Submit Testimonial</button>
                <p class="public-form-status" data-form-status role="status" aria-live="polite"></p>
            </form>
        </div>
    </section>

    <section id="guestbook" class="gb-section">
        <p class="section-label" data-i18n="connect.guestbookLabel">03 / Guestbook</p>
        <h2 class="section-title" data-i18n="connect.guestbookTitle">Guestbook</h2>

        <div class="gb-panel gb-center">
            <p class="gb-lead" data-i18n="connect.guestbookLead">Messages are private and visible only to the site administrator.</p>
            <button type="button" class="btn-primary" onclick="openGuestbookModal()" data-i18n="connect.writeMessage">Write a Message</button>
        </div>
    </section>
</div>

<div class="modal-overlay" id="guestbookModal" role="dialog" aria-modal="true" aria-labelledby="guestbookModalTitle">
    <div class="modal-container">
        <button type="button" class="modal-close" onclick="closeGuestbookModal()" aria-label="Close message form">&times;</button>
        <h3 class="modal-title" id="guestbookModalTitle" data-i18n="connect.modalTitle">Send a Private Message</h3>
        <form action="{{ route('public-api.guestbook.store') }}" method="POST" class="gb-form" data-public-form>
            @csrf
            <div class="gb-hp" aria-hidden="true">
                <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <label class="gb-field">
                <span data-i18n="connect.fieldName">Name *</span>
                <input type="text" name="name" class="gb-input" required maxlength="100" autocomplete="name">
            </label>
            <label class="gb-field">
                <span data-i18n="connect.fieldEmailOpt">Email (optional)</span>
                <input type="email" name="email" class="gb-input" maxlength="100" autocomplete="email">
            </label>
            <label class="gb-field">
                <span data-i18n="connect.fieldMessage">Message *</span>
                <textarea name="message" class="gb-input" rows="5" required maxlength="1000"></textarea>
            </label>
            <button type="submit" class="btn-primary gb-submit" data-i18n="connect.submitMessage">Send Message</button>
            <p class="public-form-status" data-form-status role="status" aria-live="polite"></p>
        </form>
    </div>
</div>

@foreach($posts as $post)
@php
    $pTitleEn = $post->title;
    $pTitleId = $post->title_id ?: $post->title;
    $pCatEn = $post->category;
    $pCatId = $post->category_id ?: $post->category;
@endphp
<div class="blog-modal-overlay" id="blogModal{{ $post->id }}" role="dialog" aria-modal="true" aria-labelledby="blogModalTitle{{ $post->id }}">
    <div class="blog-modal-container">
        <button type="button" class="blog-modal-close" onclick="closeBlogModal({{ $post->id }})" aria-label="Close article">&times;</button>
        @if($pCatEn)
            <span class="blog-category" data-i18n-en="{{ $pCatEn }}" data-i18n-id="{{ $pCatId }}">{{ $pCatEn }}</span>
        @endif
        <h2 class="blog-modal-title" id="blogModalTitle{{ $post->id }}" data-i18n-en="{{ $pTitleEn }}" data-i18n-id="{{ $pTitleId }}">{{ $pTitleEn }}</h2>
        <div class="blog-modal-meta">{{ $post->created_at->format('d M Y') }}</div>
        <div class="blog-modal-content" data-lang-pane="en">{!! $post->safe_content !!}</div>
        <div class="blog-modal-content" data-lang-pane="id" hidden>{!! $post->safe_content_id !!}</div>
    </div>
</div>
@endforeach
@endsection

@section('scripts')
<script src="{{ asset('js/public-forms.js') }}" defer></script>
<script>
    function openBlogModal(postId) {
        document.getElementById(`blogModal${postId}`)?.classList.add('active');
    }

    function closeBlogModal(postId) {
        document.getElementById(`blogModal${postId}`)?.classList.remove('active');
    }

    function openGuestbookModal() {
        document.getElementById('guestbookModal')?.classList.add('active');
    }

    function closeGuestbookModal() {
        document.getElementById('guestbookModal')?.classList.remove('active');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeGuestbookModal();
                document.querySelectorAll('.blog-modal-overlay.active').forEach((modal) => modal.classList.remove('active'));
            }
        });

        document.querySelectorAll('.modal-overlay, .blog-modal-overlay').forEach((overlay) => {
            overlay.addEventListener('click', (event) => {
                if (event.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
        });
    });
</script>
@endsection
