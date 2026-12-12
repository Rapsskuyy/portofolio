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
            <h3 class="fw-bold mb-1">Manajemen Blog & Artikel</h3>
            <p class="text-secondary small mb-0">Tulis artikel teknis dan pengumuman untuk ditampilkan di portfolio.</p>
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
                                <div class="text-secondary small text-truncate" style="max-width: 250px;">{{ $post->excerpt }}</div>
                            </td>
                            <td data-label="Kategori"><span class="badge bg-indigo text-indigo bg-opacity-20 border border-indigo px-2 py-1 rounded-2" style="background: rgba(99,102,241,0.15); color: #a5b4fc;">{{ $post->category ?? 'Umum' }}</span></td>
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
                                        class="btn btn-sm btn-outline-light rounded-2 me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editPostModal"
                                        data-action="{{ route('admin.posts.update', $post->id) }}"
                                        data-title="{{ $post->title }}"
                                        data-category="{{ $post->category }}"
                                        data-content="{{ $post->content }}"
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

    <div class="modal fade" id="editPostModal" tabindex="-1" aria-labelledby="editPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editPostLabel">Edit Artikel</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit artikel"></button>
                </div>
                <form id="editPostForm" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="editPostTitle" class="form-label">Judul Artikel</label>
                                <input type="text" name="title" id="editPostTitle" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="editPostCategory" class="form-label">Kategori</label>
                                <input type="text" name="category" id="editPostCategory" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="editPostContent" class="form-label">Konten Artikel</label>
                                <textarea name="content" id="editPostContent" class="form-control summernote-lazy" rows="8" required></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="editPostPublished">
                                    <label class="form-check-label" for="editPostPublished">Publikasikan Langsung</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addPostLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addPostLabel">Tulis Artikel Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah artikel"></button>
                </div>
                <form action="{{ route('admin.posts.store') }}" method="POST" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Judul Artikel</label>
                                <input type="text" name="title" class="form-control" placeholder="Judul artikel..." required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="category" class="form-control" placeholder="Laravel / Backend / Tips">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Konten Artikel</label>
                                <textarea name="content" id="addPostContent" class="form-control summernote-lazy" rows="8" required></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="publishCheckAdd" checked>
                                    <label class="form-check-label" for="publishCheckAdd">Publikasikan Langsung</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Artikel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function ensureEditor(textarea) {
            if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.summernote !== 'function') {
                return false;
            }
            const $el = window.jQuery(textarea);
            if (!$el.data('summernote')) {
                $el.summernote({
                    placeholder: 'Tulis isi artikel lengkap di sini...',
                    tabsize: 2,
                    height: 200
                });
            }
            return true;
        }

        const addModal = document.getElementById('addModal');
        addModal?.addEventListener('shown.bs.modal', function () {
            ensureEditor(document.getElementById('addPostContent'));
        });

        const editModal = document.getElementById('editPostModal');
        editModal?.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const content = trigger.dataset.content || '';
            document.getElementById('editPostForm').action = trigger.dataset.action || '';
            document.getElementById('editPostLabel').textContent = 'Edit Artikel: ' + (trigger.dataset.title || '');
            document.getElementById('editPostTitle').value = trigger.dataset.title || '';
            document.getElementById('editPostCategory').value = trigger.dataset.category || '';
            document.getElementById('editPostPublished').checked = trigger.dataset.published === '1';

            const textarea = document.getElementById('editPostContent');
            textarea.value = content;
            if (typeof window.jQuery !== 'undefined' && window.jQuery(textarea).data('summernote')) {
                window.jQuery(textarea).summernote('code', content);
            }
        });

        editModal?.addEventListener('shown.bs.modal', function () {
            const textarea = document.getElementById('editPostContent');
            if (ensureEditor(textarea)) {
                window.jQuery(textarea).summernote('code', textarea.value);
            }
        });
    });
</script>
@endpush
