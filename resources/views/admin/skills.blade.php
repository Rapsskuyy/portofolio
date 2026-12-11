@extends('layouts.admin', ['active' => 'skills'])

@section('title', 'Admin Dashboard - Skills')

@push('styles')
<style>
    .skill-progress {
        width: min(260px, 100%);
        height: 8px;
        background: rgba(148, 163, 184, 0.18);
        border-radius: 999px;
        overflow: hidden;
    }
    .skill-progress > span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #4f46e5, #818cf8);
    }
</style>
@endpush

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Skills</h3>
            <p class="text-secondary small mb-0">Kelola soft skills, technical skills, dan tingkat proficiency yang tampil di portfolio.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addSkillModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tambah Skill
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
                        <th>Skill</th>
                        <th>Tipe</th>
                        <th>Proficiency</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                        <tr>
                            <td class="admin-table-primary" data-label="Skill"><div class="fw-bold">{{ $skill->name }}</div></td>
                            <td data-label="Tipe">
                                <span class="badge {{ $skill->type === 'soft' ? 'bg-purple' : 'bg-primary' }} bg-opacity-20 px-2 py-1 rounded-2">
                                    {{ $skill->type === 'soft' ? 'Soft Skill' : 'Technical Skill' }}
                                </span>
                            </td>
                            <td data-label="Proficiency">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="skill-progress" role="progressbar" aria-valuenow="{{ $skill->proficiency }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $skill->name }} proficiency">
                                        <span style="width: {{ $skill->proficiency }}%"></span>
                                    </div>
                                    <strong>{{ $skill->proficiency }}%</strong>
                                </div>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2 me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSkillModal"
                                        data-action="{{ route('admin.skills.update', $skill) }}"
                                        data-name="{{ $skill->name }}"
                                        data-type="{{ $skill->type }}"
                                        data-proficiency="{{ $skill->proficiency }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.skills.delete', $skill) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus skill ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" aria-label="Hapus skill {{ $skill->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="4" class="text-center py-5 text-secondary">
                                <i class="fas fa-chart-bar fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada skill.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="editSkillModal" tabindex="-1" aria-labelledby="editSkillLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editSkillLabel">Edit Skill</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit skill"></button>
                </div>
                <form id="editSkillForm" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="editSkillName" class="form-label">Nama Skill</label>
                            <input type="text" name="name" id="editSkillName" class="form-control" maxlength="100" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-7">
                                <label for="editSkillType" class="form-label">Tipe Skill</label>
                                <select name="type" id="editSkillType" class="form-select" required>
                                    <option value="soft">Soft Skill</option>
                                    <option value="hard">Technical Skill</option>
                                </select>
                            </div>
                            <div class="col-sm-5">
                                <label for="editSkillProficiency" class="form-label">Proficiency (%)</label>
                                <input type="number" name="proficiency" id="editSkillProficiency" class="form-control" min="0" max="100" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addSkillModal" tabindex="-1" aria-labelledby="addSkillLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addSkillLabel">Tambah Skill Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah skill"></button>
                </div>
                <form action="{{ route('admin.skills.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        @include('admin.partials.skill-fields', ['skill' => null])
                    </div>
                    <div class="modal-footer modal-footer-dark">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Skill</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('editSkillModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editSkillForm').action = trigger.dataset.action || '';
        document.getElementById('editSkillName').value = trigger.dataset.name || '';
        document.getElementById('editSkillType').value = trigger.dataset.type || 'hard';
        document.getElementById('editSkillProficiency').value = trigger.dataset.proficiency || '50';
    });
</script>
@endpush
