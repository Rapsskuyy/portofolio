@extends('layouts.admin', ['active' => 'posts'])

@section('title', 'Admin Dashboard - Blog Posts')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        color: #000;
    }
</style>
@endpush

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Blog &amp; Artikel</h3>
            <p class="text-secondary small mb-0">Tulis artikel teknis bilingual (English &amp; Indonesia) untuk ditampilkan di halaman Connect.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tulis Artikel Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-20 text-success border-0 rounded-3 mb-4 alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table table-dark-custom admin-mobile-table align-middle">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Dilihat</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td class="admin-table-primary" data-label="Judul">
                                <div class="fw-bold">{{ $post->title }}</div>
                                @if($post->title_id)<div class="text-info small">{{ $post->title_id }}</div>@endif
                                <div class="text-secondary small text-truncate" style="max-width: 250px;">{{ $post->excerpt }}</div>
                            </td>
                            <td data-label="Kategori"><span class="badge bg-indigo text-indigo bg-opacity-20 border border-indigo px-2 py-1 rounded-2" style="background: rgba(99,102,241,0.15); color: #a5b4fc;">{{ $post->category ?? 'General' }}</span></td>
                            <td data-label="Status">
                                @if($post->is_published)
                                    <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-30 px-2 py-1 rounded-2">Published</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-30 px-2 py-1 rounded-2">Draft</span>
                                @endif
                            </td>
                            <td data-label="Dilihat"><span class="text-secondary small"><i class="fas fa-eye me-1"></i>{{ $post->views_count }}</span></td>
                            <td data-label="Tanggal"><span class="text-secondary small">{{ $post->created_at ? $post->created_at->format('d/m/Y') : '-' }}</span></td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPostModal"
                                        data-action="{{ route('admin.posts.update', $post->id) }}"
                                        data-title="{{ $post->title }}"
                                        data-title-id="{{ $post->title_id }}"
                                        data-category="{{ $post->category }}"
                                        data-category-id="{{ $post->category_id }}"
                                        data-content="{{ $post->content }}"
                                        data-content-id="{{ $post->content_id }}"
                                        data-published="{{ $post->is_published ? '1' : '0' }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.posts.delete', $post->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" aria-label="Hapus artikel {{ $post->title }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fas fa-newspaper fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada artikel ditulis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-25">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

    @include('admin.partials.post_modals')
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function ensureEditor(textarea) {
            if (!textarea || typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.summernote !== 'function') {
                return false;
            }
            const $el = window.jQuery(textarea);
            if (!$el.data('summernote')) {
                $el.summernote({
                    placeholder: 'Tulis isi artikel di sini...',
                    tabsize: 2,
                    height: 180
                });
            }
            return true;
        }

        const addModal = document.getElementById('addModal');
        addModal?.addEventListener('shown.bs.modal', function () {
            ensureEditor(document.getElementById('addPostContent'));
            ensureEditor(document.getElementById('addPostContentId'));
        });

        const editModal = document.getElementById('editPostModal');
        editModal?.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const content = trigger.dataset.content || '';
            const contentId = trigger.dataset.contentId || '';
            document.getElementById('editPostForm').action = trigger.dataset.action || '';
            document.getElementById('editPostLabel').textContent = 'Edit Artikel: ' + (trigger.dataset.title || '');
            document.getElementById('editPostTitle').value = trigger.dataset.title || '';
            document.getElementById('editPostTitleId').value = trigger.dataset.titleId || '';
            document.getElementById('editPostCategory').value = trigger.dataset.category || '';
            document.getElementById('editPostCategoryId').value = trigger.dataset.categoryId || '';
            document.getElementById('editPostPublished').checked = trigger.dataset.published === '1';

            const textarea = document.getElementById('editPostContent');
            const textareaId = document.getElementById('editPostContentId');
            textarea.value = content;
            textareaId.value = contentId;
            if (typeof window.jQuery !== 'undefined' && window.jQuery(textarea).data('summernote')) {
                window.jQuery(textarea).summernote('code', content);
            }
            if (typeof window.jQuery !== 'undefined' && window.jQuery(textareaId).data('summernote')) {
                window.jQuery(textareaId).summernote('code', contentId);
            }
        });

        editModal?.addEventListener('shown.bs.modal', function () {
            const textarea = document.getElementById('editPostContent');
            const textareaId = document.getElementById('editPostContentId');
            if (ensureEditor(textarea)) {
                window.jQuery(textarea).summernote('code', textarea.value);
            }
            if (ensureEditor(textareaId)) {
                window.jQuery(textareaId).summernote('code', textareaId.value);
            }
        });
    });
</script>
@endpush
