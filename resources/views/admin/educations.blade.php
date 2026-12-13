@extends('layouts.admin', ['active' => 'educations'])

@section('title', 'Admin Dashboard - Pendidikan')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Pendidikan</h3>
            <p class="text-secondary small mb-0">Kelola riwayat pendidikan formal bilingual (English &amp; Indonesia) yang ditampilkan pada halaman utama portfolio.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addEducationModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tambah Pendidikan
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
                        <th>Institusi</th>
                        <th>Jenjang &amp; Jurusan</th>
                        <th>Periode</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($educations as $education)
                        <tr>
                            <td class="admin-table-primary" data-label="Institusi">
                                <div class="fw-bold">{{ $education->institution }}</div>
                                @if($education->description)
                                    <div class="text-secondary small text-truncate" style="max-width: 300px;">{{ $education->description }}</div>
                                @endif
                            </td>
                            <td data-label="Jenjang">
                                <div>{{ $education->degree }} @if($education->degree_id)<span class="text-secondary small">/ {{ $education->degree_id }}</span>@endif</div>
                                <div class="text-secondary small">{{ $education->field_of_study }}</div>
                            </td>
                            <td data-label="Periode">
                                <span class="badge bg-secondary bg-opacity-40 text-light fw-normal px-2 py-1">{{ $education->start_year }} - {{ $education->end_year ?: 'Present' }}</span>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editEducationModal"
                                        data-action="{{ route('admin.educations.update', $education) }}"
                                        data-institution="{{ $education->institution }}"
                                        data-institution-id="{{ $education->institution_id }}"
                                        data-degree="{{ $education->degree }}"
                                        data-degree-id="{{ $education->degree_id }}"
                                        data-field="{{ $education->field_of_study }}"
                                        data-field-id="{{ $education->field_of_study_id }}"
                                        data-start="{{ $education->start_year }}"
                                        data-end="{{ $education->end_year }}"
                                        data-description="{{ $education->description }}"
                                        data-description-id="{{ $education->description_id }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.educations.delete', $education) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pendidikan ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" aria-label="Hapus pendidikan {{ $education->institution }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="4" class="text-center py-5 text-secondary">
                                <i class="fas fa-graduation-cap fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada riwayat pendidikan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.education_modals')
@endsection

@push('scripts')
<script>
    document.getElementById('editEducationModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editEducationForm').action = trigger.dataset.action || '';
        document.getElementById('editEduInstitution').value = trigger.dataset.institution || '';
        document.getElementById('editEduInstitutionId').value = trigger.dataset.institutionId || '';
        document.getElementById('editEduDegree').value = trigger.dataset.degree || '';
        document.getElementById('editEduDegreeId').value = trigger.dataset.degreeId || '';
        document.getElementById('editEduField').value = trigger.dataset.field || '';
        document.getElementById('editEduFieldId').value = trigger.dataset.fieldId || '';
        document.getElementById('editEduStart').value = trigger.dataset.start || '';
        document.getElementById('editEduEnd').value = trigger.dataset.end || '';
        document.getElementById('editEduDescription').value = trigger.dataset.description || '';
        document.getElementById('editEduDescriptionId').value = trigger.dataset.descriptionId || '';
    });
</script>
@endpush
