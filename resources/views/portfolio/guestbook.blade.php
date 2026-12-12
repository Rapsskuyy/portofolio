@extends('layouts.portfolio')

@section('title', 'Connect - Raffa Nur Musyaffa')

@section('content')
<div class="site-container">

    <section id="blog" class="gb-section">
        <p class="section-label">01 / Blog</p>
        <h1 class="section-title">Blog &amp; Catatan</h1>
        <p class="gb-lead">Artikel singkat tentang apa yang sedang saya pelajari dan kerjakan.</p>

        @if($posts->count() > 0)
            <div class="blog-grid">
                @foreach($posts->take(6) as $post)
                    <article class="blog-card" onclick="openBlogModal({{ $post->id }})" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openBlogModal({{ $post->id }});}">
                        <div class="blog-card-body">
                            <div class="blog-meta">
                                @if($post->category)
                                    <span class="blog-category">{{ $post->category }}</span>
                                @endif
                                <span class="blog-date">{{ $post->created_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="blog-title">{{ $post->title }}</h2>
                            <p class="blog-excerpt">{{ $post->excerpt }}</p>
                        </div>
                        <div class="blog-card-footer">
                            <span class="blog-read-more">Baca selengkapnya &rarr;</span>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="gb-empty">
                <strong>Belum ada artikel</strong>
                <span>Catatan dan artikel teknis terbaru sedang disiapkan.</span>
            </div>
        @endif
    </section>

    <section id="testimonials" class="gb-section">
        <p class="section-label">02 / Testimonials</p>
        <h2 class="section-title">Testimonials</h2>

        @if($testimonials->count() > 0)
            <div class="gb-testimonials">
                @foreach($testimonials as $testimonial)
                    <figure class="gb-card">
                        <div class="gb-stars" role="img" aria-label="Rating {{ $testimonial->rating }} dari 5">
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
                <strong>Belum ada testimoni</strong>
                <span>Jadilah yang pertama membagikan pengalaman Anda.</span>
            </div>
        @endif

        <div class="gb-panel">
            <h3 class="gb-panel-title">Share Your Experience</h3>
            <form action="{{ route('public-api.testimonials.store') }}" method="POST" class="gb-form" data-public-form>
                @csrf
                <div class="gb-hp" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div class="gb-form-row">
                    <label class="gb-field">
                        <span>Nama *</span>
                        <input type="text" name="name" class="gb-input" required maxlength="100" autocomplete="name" value="{{ old('name') }}">
                    </label>
                    <label class="gb-field">
                        <span>Email *</span>
                        <input type="email" name="email" class="gb-input" required maxlength="100" autocomplete="email" value="{{ old('email') }}">
                    </label>
                </div>
                <label class="gb-field">
                    <span>Posisi / Peran</span>
                    <input type="text" name="position" class="gb-input" maxlength="100" placeholder="Contoh: Guru, Pengunjung" value="{{ old('position') }}">
                </label>
                <label class="gb-field">
                    <span>Testimoni *</span>
                    <textarea name="message" class="gb-input" rows="4" required minlength="10" maxlength="1000">{{ old('message') }}</textarea>
                </label>
                <label class="gb-field">
                    <span>Rating *</span>
                    <select name="rating" class="gb-input" required>
                        <option value="">Pilih rating</option>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Good</option>
                        <option value="3">3 - Average</option>
                        <option value="2">2 - Below Average</option>
                        <option value="1">1 - Poor</option>
                    </select>
                </label>
                <button type="submit" class="btn-primary gb-submit">Kirim Testimoni</button>
                <p class="public-form-status" data-form-status role="status" aria-live="polite"></p>
            </form>
        </div>
    </section>

    <section id="guestbook" class="gb-section">
        <p class="section-label">03 / Guestbook</p>
        <h2 class="section-title">Guestbook</h2>

        <div class="gb-panel gb-center">
            <p class="gb-lead"><strong>Pesan bersifat pribadi</strong> dan hanya dapat dilihat oleh admin.</p>
            <button type="button" class="btn-primary" onclick="openGuestbookModal()">Tulis Pesan</button>
        </div>
    </section>
</div>

<div class="modal-overlay" id="guestbookModal" role="dialog" aria-modal="true" aria-labelledby="guestbookModalTitle">
    <div class="modal-container">
        <button type="button" class="modal-close" onclick="closeGuestbookModal()" aria-label="Tutup form pesan">&times;</button>
        <h3 class="modal-title" id="guestbookModalTitle">Kirim Pesan Pribadi</h3>
        <form action="{{ route('public-api.guestbook.store') }}" method="POST" class="gb-form" data-public-form>
            @csrf
            <div class="gb-hp" aria-hidden="true">
                <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <label class="gb-field">
                <span>Nama *</span>
                <input type="text" name="name" class="gb-input" required maxlength="100" autocomplete="name">
            </label>
            <label class="gb-field">
                <span>Email (opsional)</span>
                <input type="email" name="email" class="gb-input" maxlength="100" autocomplete="email">
            </label>
            <label class="gb-field">
                <span>Pesan *</span>
                <textarea name="message" class="gb-input" rows="5" required maxlength="1000"></textarea>
            </label>
            <button type="submit" class="btn-primary gb-submit">Kirim Pesan</button>
            <p class="public-form-status" data-form-status role="status" aria-live="polite"></p>
        </form>
    </div>
</div>

@foreach($posts as $post)
<div class="blog-modal-overlay" id="blogModal{{ $post->id }}" role="dialog" aria-modal="true" aria-labelledby="blogModalTitle{{ $post->id }}">
    <div class="blog-modal-container">
        <button type="button" class="blog-modal-close" onclick="closeBlogModal({{ $post->id }})" aria-label="Tutup artikel">&times;</button>
        @if($post->category)
            <span class="blog-category">{{ $post->category }}</span>
        @endif
        <h2 class="blog-modal-title" id="blogModalTitle{{ $post->id }}">{{ $post->title }}</h2>
        <div class="blog-modal-meta">{{ $post->created_at->format('d M Y') }}</div>
        <div class="blog-modal-content">{!! $post->safe_content !!}</div>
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
