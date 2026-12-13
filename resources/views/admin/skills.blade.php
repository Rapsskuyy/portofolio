@extends('layouts.admin', ['active' => 'skills'])

@section('title', 'Admin Dashboard - Skills')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Skills</h3>
            <p class="text-secondary small mb-0">Kelola daftar soft skills dan technical skills bilingual (English &amp; Indonesia) tanpa bar persentase.</p>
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
                        <th>Skill (English)</th>
                        <th>Skill (Indonesia)</th>
                        <th>Tipe</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($skills as $skill)
                        <tr>
                            <td class="admin-table-primary" data-label="Skill (EN)"><div class="fw-bold">{{ $skill->name }}</div></td>
                            <td data-label="Skill (ID)"><span class="text-secondary">{{ $skill->name_id ?: $skill->name }}</span></td>
                            <td data-label="Tipe">
                                <span class="badge {{ $skill->type === 'soft' ? 'bg-info text-info border border-info' : 'bg-primary text-light border border-primary' }} bg-opacity-20 px-2 py-1 rounded-2">
                                    {{ $skill->type === 'soft' ? 'Soft Skill' : 'Technical Skill' }}
                                </span>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSkillModal"
                                        data-action="{{ route('admin.skills.update', $skill) }}"
                                        data-name="{{ $skill->name }}"
                                        data-name-id="{{ $skill->name_id }}"
                                        data-type="{{ $skill->type }}"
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
                                <i class="fas fa-list-ul fa-3x mb-3 d-block opacity-40"></i>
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
                            <label for="editSkillName" class="form-label">Nama Skill (English)</label>
                            <input type="text" name="name" id="editSkillName" class="form-control" maxlength="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="editSkillNameId" class="form-label">Nama Skill (Indonesia - Opsional)</label>
                            <input type="text" name="name_id" id="editSkillNameId" class="form-control" maxlength="100" placeholder="Kosongkan jika sama (cth: Laravel, PHP)">
                        </div>
                        <div>
                            <label for="editSkillType" class="form-label">Tipe Skill</label>
                            <select name="type" id="editSkillType" class="form-select" required>
                                <option value="soft">Soft Skill</option>
                                <option value="hard">Technical Skill</option>
                            </select>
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
        document.getElementById('editSkillNameId').value = trigger.dataset.nameId || '';
        document.getElementById('editSkillType').value = trigger.dataset.type || 'hard';
    });
</script>
@endpush
