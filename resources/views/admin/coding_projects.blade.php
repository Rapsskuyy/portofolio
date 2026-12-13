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
                        <th>Urutan</th>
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
                                        <div class="text-secondary small text-truncate" style="max-width: 200px;">{{ $project->description }}</div>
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
                            <td data-label="Urutan"><span class="badge bg-secondary bg-opacity-25 text-light px-2 py-1">{{ $project->order ?? 0 }}</span></td>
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
                                        class="btn btn-sm btn-outline-light rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCodingProjectModal"
                                        data-action="{{ route('admin.coding_projects.update', $project->id) }}"
                                        data-title="{{ $project->title }}"
                                        data-title-id="{{ $project->title_id }}"
                                        data-category="{{ $project->category }}"
                                        data-category-id="{{ $project->category_id }}"
                                        data-type="{{ $project->type ?? 'school' }}"
                                        data-year="{{ $project->year }}"
                                        data-order="{{ $project->order ?? 0 }}"
                                        data-description="{{ $project->description }}"
                                        data-description-id="{{ $project->description_id }}"
                                        data-technologies="{{ $techCsv }}"
                                        data-image-url="{{ $project->image_url }}"
                                        data-demo-url="{{ $project->demo_url }}"
                                        data-github-url="{{ $project->github_url }}"
                                        data-arch="{{ $project->architecture_diagram }}"
                                        data-arch-id="{{ $project->architecture_diagram_id }}"
                                        data-schema="{{ $project->database_schema }}"
                                        data-snippet="{{ $project->code_snippet }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <a href="{{ route('admin.project-details.edit', $project->id) }}" class="btn btn-sm btn-outline-info rounded-2" title="Kelola Technical Specs">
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
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada project coding. Klik tombol <strong>Tambah Project Baru</strong>!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.coding_project_modals')
@endsection

@push('scripts')
<script>
    document.getElementById('editCodingProjectModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editCodingProjectForm').action = trigger.dataset.action || '';
        document.getElementById('editCodingProjectLabel').innerHTML = '<i class="fas fa-edit text-primary me-2" aria-hidden="true"></i>Edit Project: ' + (trigger.dataset.title || '');
        document.getElementById('editCpTitle').value = trigger.dataset.title || '';
        document.getElementById('editCpTitleId').value = trigger.dataset.titleId || '';
        document.getElementById('editCpCategory').value = trigger.dataset.category || 'web';
        document.getElementById('editCpCategoryId').value = trigger.dataset.categoryId || '';
        document.getElementById('editCpType').value = trigger.dataset.type || 'school';
        document.getElementById('editCpYear').value = trigger.dataset.year || '';
        document.getElementById('editCpOrder').value = trigger.dataset.order ?? '0';
        document.getElementById('editCpDescription').value = trigger.dataset.description || '';
        document.getElementById('editCpDescriptionId').value = trigger.dataset.descriptionId || '';
        document.getElementById('editCpTechnologies').value = trigger.dataset.technologies || '';
        document.getElementById('editCpImageFile').value = '';
        document.getElementById('editCpImageUrl').value = trigger.dataset.imageUrl || '';
        document.getElementById('editCpDemoUrl').value = trigger.dataset.demoUrl || '';
        document.getElementById('editCpGithubUrl').value = trigger.dataset.githubUrl || '';
        document.getElementById('editCpArch').value = trigger.dataset.arch || '';
        document.getElementById('editCpArchId').value = trigger.dataset.archId || '';
        document.getElementById('editCpSchema').value = trigger.dataset.schema || '';
        document.getElementById('editCpSnippet').value = trigger.dataset.snippet || '';
    });
</script>
@endpush
