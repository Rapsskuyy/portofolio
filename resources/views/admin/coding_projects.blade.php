@extends('layouts.admin', ['active' => 'coding-projects'])

@section('title', 'Admin Dashboard - Project Coding')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Project Coding</h3>
            <p class="text-secondary small mb-0">Kelola daftar project, upload screenshot/gambar dari komputer, dan spesifikasi teknis.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tambah Project Baru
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
                        <th>Project</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Tahun</th>
                        <th>Teknologi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        @php $techCsv = is_array($project->technologies) ? implode(', ', $project->technologies) : ''; @endphp
                        <tr>
                            <td class="admin-table-primary" data-label="Project">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $project->formatted_image_url }}" alt="{{ $project->title }}" class="project-thumb" loading="lazy" decoding="async" onerror="this.hidden=true">
                                    <div>
                                        <div class="fw-bold">{{ $project->title }}</div>
                                        <div class="text-secondary small text-truncate" style="max-width: 250px;">{{ $project->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Kategori"><span class="badge bg-indigo text-indigo bg-opacity-20 border border-indigo px-2 py-1 rounded-2" style="background: rgba(99,102,241,0.15); color: #a5b4fc;">{{ ucfirst($project->category) }}</span></td>
                            <td data-label="Tipe">
                                @if(($project->type ?? 'school') == 'internship')
                                    <span class="badge bg-success bg-opacity-20 border border-success text-success px-2 py-1 rounded-2">Internship</span>
                                @elseif(($project->type ?? 'school') == 'personal')
                                    <span class="badge bg-warning bg-opacity-20 border border-warning text-warning px-2 py-1 rounded-2">Personal</span>
                                @else
                                    <span class="badge bg-info bg-opacity-20 border border-info text-info px-2 py-1 rounded-2">School</span>
                                @endif
                            </td>
                            <td data-label="Tahun"><span class="text-secondary small">{{ $project->year ?? '-' }}</span></td>
                            <td data-label="Teknologi">
                                <div class="d-flex flex-wrap gap-1">
                                    @if(is_array($project->technologies))
                                        @foreach($project->technologies as $tech)
                                            <span class="badge bg-secondary bg-opacity-40 text-light fw-normal" style="font-size: 11px;">{{ $tech }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2 me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCodingProjectModal"
                                        data-action="{{ route('admin.coding_projects.update', $project->id) }}"
                                        data-title="{{ $project->title }}"
                                        data-category="{{ $project->category }}"
                                        data-type="{{ $project->type ?? 'school' }}"
                                        data-year="{{ $project->year }}"
                                        data-description="{{ $project->description }}"
                                        data-technologies="{{ $techCsv }}"
                                        data-image-url="{{ $project->image_url }}"
                                        data-demo-url="{{ $project->demo_url }}"
                                        data-github-url="{{ $project->github_url }}"
                                        data-arch="{{ $project->architecture_diagram }}"
                                        data-schema="{{ $project->database_schema }}"
                                        data-snippet="{{ $project->code_snippet }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <a href="{{ route('admin.project-details.edit', $project->id) }}" class="btn btn-sm btn-outline-info rounded-2 me-1" title="Kelola Technical Specs">
                                        <i class="fas fa-layer-group me-1"></i> Specs
                                    </a>
                                    <form action="{{ route('admin.coding_projects.delete', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus project ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" aria-label="Hapus project {{ $project->title }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada project coding. Klik tombol <strong>Tambah Project Baru</strong>!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="editCodingProjectModal" tabindex="-1" aria-labelledby="editCodingProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editCodingProjectLabel"><i class="fas fa-edit text-primary me-2" aria-hidden="true"></i>Edit Project</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit project"></button>
                </div>
                <form id="editCodingProjectForm" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editCpTitle" class="form-label">Judul Project</label>
                                <input type="text" name="title" id="editCpTitle" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label for="editCpCategory" class="form-label">Kategori</label>
                                <input type="text" name="category" id="editCpCategory" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label for="editCpType" class="form-label">Tipe</label>
                                <select name="type" id="editCpType" class="form-select bg-dark text-white border-secondary">
                                    <option value="school">School</option>
                                    <option value="internship">Internship</option>
                                    <option value="personal">Personal</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="editCpYear" class="form-label">Tahun</label>
                                <input type="number" name="year" id="editCpYear" class="form-control">
                            </div>
                            <div class="col-12">
                                <label for="editCpDescription" class="form-label">Deskripsi Singkat</label>
                                <textarea name="description" id="editCpDescription" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpTechnologies" class="form-label">Teknologi (pisahkan dengan koma)</label>
                                <input type="text" name="technologies" id="editCpTechnologies" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpImageFile" class="form-label"><i class="fas fa-upload me-1 text-info" aria-hidden="true"></i> Upload Gambar (Dari Explorer Computer)</label>
                                <input type="file" name="image_file" id="editCpImageFile" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                                <small class="text-secondary">Pilih file image (PNG, JPG, GIF, atau WEBP) maks 5MB.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="editCpImageUrl" class="form-label">Atau Path/URL Gambar Manual</label>
                                <input type="text" name="image_url" id="editCpImageUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpDemoUrl" class="form-label">Live Demo URL</label>
                                <input type="url" name="demo_url" id="editCpDemoUrl" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="editCpGithubUrl" class="form-label">GitHub Repository URL</label>
                                <input type="url" name="github_url" id="editCpGithubUrl" class="form-control">
                            </div>
                            <div class="col-12"><hr class="my-2 border-secondary"></div>
                            <div class="col-12"><h3 class="h6 fw-bold text-indigo"><i class="fas fa-code me-2" aria-hidden="true"></i>Spesifikasi Teknis Backend</h3></div>
                            <div class="col-12">
                                <label for="editCpArch" class="form-label">System Architecture</label>
                                <textarea name="architecture_diagram" id="editCpArch" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpSchema" class="form-label">Database Schema</label>
                                <textarea name="database_schema" id="editCpSchema" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label for="editCpSnippet" class="form-label">Code Snippet Terbaik</label>
                                <textarea name="code_snippet" id="editCpSnippet" class="form-control text-monospace" rows="4" style="font-family: monospace;"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-1" aria-hidden="true"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addCodingProjectLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addCodingProjectLabel"><i class="fas fa-plus-circle text-primary me-2" aria-hidden="true"></i>Tambah Project Coding Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah project"></button>
                </div>
                <form action="{{ route('admin.coding_projects.store') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column flex-grow-1 overflow-hidden" style="min-height: 0;">
                    @csrf
                    <div class="modal-body p-4" style="overflow-y: auto; max-height: calc(100dvh - 12rem);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Judul Project</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: E-Commerce REST API" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="category" class="form-control" value="web" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tipe</label>
                                <select name="type" class="form-select bg-dark text-white border-secondary">
                                    <option value="school" selected>School</option>
                                    <option value="internship">Internship</option>
                                    <option value="personal">Personal</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="year" class="form-control" value="{{ date('Y') }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi Singkat</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Penjelasan singkat mengenai fitur utama project..." required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Teknologi (pisahkan dengan koma)</label>
                                <input type="text" name="technologies" class="form-control" placeholder="Laravel, MySQL, Redis, Docker">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="fas fa-upload me-1 text-info"></i> Upload Gambar (Dari Explorer Computer)</label>
                                <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
                                <small class="text-secondary" style="font-size: 11px;">Pilih file image (PNG, JPG, GIF, atau WEBP) maks 5MB.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Atau Path/URL Gambar Manual</label>
                                <input type="text" name="image_url" class="form-control" placeholder="Contoh: images/coding-projects/demo.webp">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Live Demo URL</label>
                                <input type="url" name="demo_url" class="form-control" placeholder="https://myproject.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">GitHub Repository URL</label>
                                <input type="url" name="github_url" class="form-control" placeholder="https://github.com/Rapsskuyy/myproject">
                            </div>
                            <div class="col-12"><hr class="my-2 border-secondary"></div>
                            <div class="col-12"><h6 class="fw-bold text-indigo"><i class="fas fa-code me-2"></i>Spesifikasi Teknis Backend</h6></div>
                            <div class="col-12">
                                <label class="form-label">System Architecture</label>
                                <textarea name="architecture_diagram" class="form-control" rows="3" placeholder="Perancangan arsitektur microservice/monolith..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Database Schema</label>
                                <textarea name="database_schema" class="form-control" rows="3" placeholder="e.g. Users: id, name. Orders: id, user_id, amount."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Code Snippet Terbaik</label>
                                <textarea name="code_snippet" class="form-control text-monospace" rows="4" style="font-family: monospace;" placeholder="// Contoh potongan kode penting..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark flex-shrink-0">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-plus me-1"></i> Simpan Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('editCodingProjectModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editCodingProjectForm').action = trigger.dataset.action || '';
        document.getElementById('editCodingProjectLabel').innerHTML = '<i class="fas fa-edit text-primary me-2" aria-hidden="true"></i>Edit Project: ' + (trigger.dataset.title || '');
        document.getElementById('editCpTitle').value = trigger.dataset.title || '';
        document.getElementById('editCpCategory').value = trigger.dataset.category || 'web';
        document.getElementById('editCpType').value = trigger.dataset.type || 'school';
        document.getElementById('editCpYear').value = trigger.dataset.year || '';
        document.getElementById('editCpDescription').value = trigger.dataset.description || '';
        document.getElementById('editCpTechnologies').value = trigger.dataset.technologies || '';
        document.getElementById('editCpImageFile').value = '';
        document.getElementById('editCpImageUrl').value = trigger.dataset.imageUrl || '';
        document.getElementById('editCpDemoUrl').value = trigger.dataset.demoUrl || '';
        document.getElementById('editCpGithubUrl').value = trigger.dataset.githubUrl || '';
        document.getElementById('editCpArch').value = trigger.dataset.arch || '';
        document.getElementById('editCpSchema').value = trigger.dataset.schema || '';
        document.getElementById('editCpSnippet').value = trigger.dataset.snippet || '';
    });
</script>
@endpush
