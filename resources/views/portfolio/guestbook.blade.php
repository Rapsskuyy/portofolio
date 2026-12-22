@extends('layouts.portfolio')

@section('title', 'Contact - Raffa Nur Musyaffa')

@section('content')
<div class="site-container">
    @php
        $hasPosts = $posts->count() > 0;
        $hasTestimonials = $testimonials->count() > 0;
    @endphp

    @if($hasPosts)
    <section id="blog" class="gb-section">
        <p class="section-label" data-i18n="connect.blogLabel">01 / Blog</p>
        <h1 class="section-title" data-i18n="connect.blogTitle">Blog &amp; Technical Notes</h1>
        <p class="gb-lead" data-i18n="connect.blogLead">Short articles on software engineering concepts and projects I am currently building.</p>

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
    </section>
    @endif

    <section id="guestbook" class="gb-section">
        <p class="section-label" data-i18n="connect.guestbookLabel">Direct Contact</p>
        @if(!$hasPosts)
            <h1 class="section-title" data-i18n="connect.guestbookTitle">Contact</h1>
        @else
            <h2 class="section-title" data-i18n="connect.guestbookTitle">Contact</h2>
        @endif
        <p class="gb-lead" data-i18n="connect.contactPrompt">For scholarship, internship, or collaboration inquiries, send a private message below or use the contact details in the footer.</p>

        <div class="gb-panel">
            <h3 class="gb-panel-title" data-i18n="connect.modalTitle">Send a Private Message</h3>
            <p class="gb-lead" style="margin-top: 0;" data-i18n="connect.guestbookLead">Messages are private and visible only to the site administrator.</p>
            <form action="{{ route('public-api.guestbook.store') }}" method="POST" class="gb-form" data-public-form>
                @csrf
                <div class="gb-hp" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="gb-form-row">
                    <label class="gb-field">
                        <span data-i18n="connect.fieldName">Name *</span>
                        <input type="text" name="name" class="gb-input" required maxlength="100" autocomplete="name">
                    </label>
                    <label class="gb-field">
                        <span data-i18n="connect.fieldEmailOpt">Email (optional)</span>
                        <input type="email" name="email" class="gb-input" maxlength="100" autocomplete="email">
                    </label>
                </div>
                <label class="gb-field">
                    <span data-i18n="connect.fieldMessage">Message *</span>
                    <textarea name="message" class="gb-input" rows="5" required maxlength="1000"></textarea>
                </label>
                <button type="submit" class="btn-primary gb-submit" data-i18n="connect.submitMessage">Send Message</button>
                <p class="public-form-status" data-form-status role="status" aria-live="polite"></p>
            </form>
        </div>
    </section>

    @if($hasTestimonials)
    <section id="testimonials" class="gb-section">
        <p class="section-label">{{ $hasPosts ? '02 / ' : '' }}<span data-i18n="connect.testimonialsTitle">Testimonials</span></p>
        <h2 class="section-title" data-i18n="connect.testimonialsTitle">Testimonials</h2>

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
    </section>
    @endif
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
