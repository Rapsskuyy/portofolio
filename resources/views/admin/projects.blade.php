@extends('layouts.admin', ['active' => 'projects'])

@section('title', 'Admin Dashboard - Galeri Project')

@push('styles')
<style>
    .project-thumb {
        width: 56px;
        height: 56px;
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Galeri Project</h3>
            <p class="text-secondary small mb-0">Kelola dokumentasi event, kepanitiaan, dan galeri portfolio yang tampil di section Gallery.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tambah Galeri Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-20 text-success border-0 rounded-3 mb-4 alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-20 text-danger border-0 rounded-3 mb-4 alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i> {{ $errors->first() }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table table-dark-custom admin-mobile-table align-middle">
                <thead>
                    <tr>
                        <th>Item Galeri</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Link</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td class="admin-table-primary" data-label="Item Galeri">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $project->formatted_image_url }}" alt="{{ $project->title }}" class="project-thumb" loading="lazy" decoding="async" onerror="this.hidden=true">
                                    <div>
                                        <div class="fw-bold">{{ $project->title }}</div>
                                        <div class="text-secondary small text-truncate" style="max-width: 320px;">{{ $project->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Urutan">
                                <span class="badge bg-secondary bg-opacity-40 text-light fw-normal px-2 py-1">{{ $project->order }}</span>
                            </td>
                            <td data-label="Status">
                                @if($project->is_visible)
                                    <span class="badge bg-success bg-opacity-20 border border-success text-success px-2 py-1 rounded-2">Tampil</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-20 border border-secondary text-secondary px-2 py-1 rounded-2">Tersembunyi</span>
                                @endif
                            </td>
                            <td data-label="Link">
                                <div class="d-flex gap-2">
                                    @if($project->project_url)
                                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="text-info text-decoration-none small"><i class="fas fa-external-link-alt"></i> Web</a>
                                    @endif
                                    @if($project->github_url)
                                        <a href="{{ $project->github_url }}" target="_blank" rel="noopener" class="text-light text-decoration-none small"><i class="fab fa-github"></i> Repo</a>
                                    @endif
                                    @if(!$project->project_url && !$project->github_url)
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editProjectModal"
                                        data-action="{{ route('admin.projects.update', $project->id) }}"
                                        data-title="{{ $project->title }}"
                                        data-title-id="{{ $project->title_id }}"
                                        data-order="{{ $project->order }}"
                                        data-description="{{ $project->description }}"
                                        data-description-id="{{ $project->description_id }}"
                                        data-image-url="{{ $project->image_url }}"
                                        data-project-url="{{ $project->project_url }}"
                                        data-github-url="{{ $project->github_url }}"
                                        data-visible="{{ $project->is_visible ? '1' : '0' }}"
                                    >
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus item galeri ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus item galeri {{ $project->title }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fas fa-images fa-3x mb-3 opacity-25 d-block"></i>
                                Belum ada item galeri project yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="editProjectModal" tabindex="-1" aria-labelledby="editProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content modal-content-dark">
                <form id="editProjectForm" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    @method('PUT')
                    <div class="modal-header modal-header-dark flex-shrink-0">
                        <h2 class="modal-title h5 fw-bold" id="editProjectLabel">Edit Item Galeri</h2>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit galeri"></button>
                    </div>
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="editProjectTitle" class="form-label small text-secondary">Judul Item / Event (English)</label>
                                <input type="text" name="title" id="editProjectTitle" class="form-control" required>
                            </div>
                            <div class="col-md-5">
                                <label for="editProjectTitleId" class="form-label small text-secondary">Judul (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" id="editProjectTitleId" class="form-control" placeholder="Opsional...">
                            </div>
                            <div class="col-md-2">
                                <label for="editProjectOrder" class="form-label small text-secondary">Urutan</label>
                                <input type="number" name="order" id="editProjectOrder" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectDescription" class="form-label small text-secondary">Deskripsi Ringkas (English)</label>
                                <textarea name="description" id="editProjectDescription" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectDescriptionId" class="form-label small text-secondary">Deskripsi Ringkas (Indonesia - Opsional)</label>
                                <textarea name="description_id" id="editProjectDescriptionId" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectImage" class="form-label small text-secondary">Ganti Gambar (Upload File)</label>
                                <input type="file" name="image" id="editProjectImage" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <small class="text-secondary">Maksimal 5MB (JPG, PNG, WebP). Kosongkan jika tidak diubah.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectImageUrl" class="form-label small text-secondary">Atau URL Gambar Eksternal</label>
                                <input type="text" name="image_url" id="editProjectImageUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectUrl" class="form-label small text-secondary">Link Project (Opsional)</label>
                                <input type="url" name="project_url" id="editProjectUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editProjectGithub" class="form-label small text-secondary">Link GitHub (Opsional)</label>
                                <input type="url" name="github_url" id="editProjectGithub" class="form-control">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="editProjectVisible">
                                    <label class="form-check-label" for="editProjectVisible">Tampilkan di website publik</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background: var(--primary); border: none;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content modal-content-dark">
                <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-header modal-header-dark flex-shrink-0">
                        <h2 class="modal-title h5 fw-bold" id="addProjectLabel">Tambah Item Galeri Baru</h2>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah galeri"></button>
                    </div>
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label small text-secondary">Judul Item / Event (English)</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Bulan Bahasa 2025" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small text-secondary">Judul (Indonesia - Opsional)</label>
                                <input type="text" name="title_id" class="form-control" placeholder="Opsional...">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-secondary">Urutan</label>
                                <input type="number" name="order" class="form-control" value="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Deskripsi Ringkas (English)</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Role or activity description..." required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Deskripsi Ringkas (Indonesia - Opsional)</label>
                                <textarea name="description_id" class="form-control" rows="3" placeholder="Opsional..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Upload Gambar</label>
                                <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <small class="text-secondary" style="font-size: 11px;">Maksimal 5MB (JPG, PNG, WebP).</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Atau URL Gambar</label>
                                <input type="text" name="image_url" class="form-control" placeholder="https://... atau projects/gambar.webp">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Link Project (Opsional)</label>
                                <input type="url" name="project_url" class="form-control" placeholder="https://...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Link GitHub (Opsional)</label>
                                <input type="url" name="github_url" class="form-control" placeholder="https://github.com/...">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_visible" value="1" id="visibleCheckAdd" checked>
                                    <label class="form-check-label" for="visibleCheckAdd">Tampilkan di website publik</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" style="background: var(--primary); border: none;">Simpan Galeri</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('editProjectModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editProjectForm').action = trigger.dataset.action || '';
        document.getElementById('editProjectLabel').textContent = 'Edit Item Galeri: ' + (trigger.dataset.title || '');
        document.getElementById('editProjectTitle').value = trigger.dataset.title || '';
        document.getElementById('editProjectTitleId').value = trigger.dataset.titleId || '';
        document.getElementById('editProjectOrder').value = trigger.dataset.order || '0';
        document.getElementById('editProjectDescription').value = trigger.dataset.description || '';
        document.getElementById('editProjectDescriptionId').value = trigger.dataset.descriptionId || '';
        document.getElementById('editProjectImage').value = '';
        document.getElementById('editProjectImageUrl').value = trigger.dataset.imageUrl || '';
        document.getElementById('editProjectUrl').value = trigger.dataset.projectUrl || '';
        document.getElementById('editProjectGithub').value = trigger.dataset.githubUrl || '';
        document.getElementById('editProjectVisible').checked = trigger.dataset.visible === '1';
    });
</script>
@endpush
