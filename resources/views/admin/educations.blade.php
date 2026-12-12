@extends('layouts.admin', ['active' => 'educations'])

@section('title', 'Admin Dashboard - Pendidikan')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Pendidikan</h3>
            <p class="text-secondary small mb-0">Kelola riwayat pendidikan formal yang ditampilkan pada halaman utama portfolio.</p>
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
                                <div>{{ $education->degree }}</div>
                                <div class="text-secondary small">{{ $education->field_of_study }}</div>
                            </td>
                            <td data-label="Periode">
                                <span class="badge bg-secondary bg-opacity-40 text-light fw-normal px-2 py-1">{{ $education->start_year }} - {{ $education->end_year ?: 'Sekarang' }}</span>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2 me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editEducationModal"
                                        data-action="{{ route('admin.educations.update', $education) }}"
                                        data-institution="{{ $education->institution }}"
                                        data-degree="{{ $education->degree }}"
                                        data-field="{{ $education->field_of_study }}"
                                        data-start="{{ $education->start_year }}"
                                        data-end="{{ $education->end_year }}"
                                        data-description="{{ $education->description }}"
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

    <div class="modal fade" id="editEducationModal" tabindex="-1" aria-labelledby="editEducationLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="editEducationLabel">Edit Pendidikan</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form edit pendidikan"></button>
                </div>
                <form id="editEducationForm" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editEduInstitution" class="form-label">Institusi / Sekolah</label>
                                <input type="text" name="institution" id="editEduInstitution" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduDegree" class="form-label">Jenjang</label>
                                <input type="text" name="degree" id="editEduDegree" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editEduField" class="form-label">Jurusan / Bidang Studi</label>
                                <input type="text" name="field_of_study" id="editEduField" class="form-control" maxlength="150" required>
                            </div>
                            <div class="col-md-3">
                                <label for="editEduStart" class="form-label">Tahun Mulai</label>
                                <input type="text" name="start_year" id="editEduStart" class="form-control" maxlength="30" required>
                            </div>
                            <div class="col-md-3">
                                <label for="editEduEnd" class="form-label">Tahun Selesai</label>
                                <input type="text" name="end_year" id="editEduEnd" class="form-control" maxlength="30" placeholder="Kosong = Sekarang">
                            </div>
                            <div class="col-12">
                                <label for="editEduDescription" class="form-label">Deskripsi</label>
                                <textarea name="description" id="editEduDescription" class="form-control" rows="3" maxlength="1000"></textarea>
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

    <div class="modal fade" id="addEducationModal" tabindex="-1" aria-labelledby="addEducationLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-dark">
                <div class="modal-header modal-header-dark">
                    <h2 class="modal-title h5 fw-bold" id="addEducationLabel">Tambah Pendidikan Baru</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup form tambah pendidikan"></button>
                </div>
                <form action="{{ route('admin.educations.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Institusi / Sekolah</label>
                                <input type="text" name="institution" class="form-control" placeholder="Contoh: SMKN 1 Depok" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jenjang</label>
                                <input type="text" name="degree" class="form-control" placeholder="Contoh: Sekolah Menengah Kejuruan" maxlength="150" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jurusan / Bidang Studi</label>
                                <input type="text" name="field_of_study" class="form-control" placeholder="Contoh: PPLG" maxlength="150" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tahun Mulai</label>
                                <input type="text" name="start_year" class="form-control" placeholder="2024/2025" maxlength="30" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tahun Selesai</label>
                                <input type="text" name="end_year" class="form-control" placeholder="2026/2027" maxlength="30">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="description" class="form-control" rows="3" maxlength="1000"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modal-footer-dark">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Pendidikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('editEducationModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editEducationForm').action = trigger.dataset.action || '';
        document.getElementById('editEduInstitution').value = trigger.dataset.institution || '';
        document.getElementById('editEduDegree').value = trigger.dataset.degree || '';
        document.getElementById('editEduField').value = trigger.dataset.field || '';
        document.getElementById('editEduStart').value = trigger.dataset.start || '';
        document.getElementById('editEduEnd').value = trigger.dataset.end || '';
        document.getElementById('editEduDescription').value = trigger.dataset.description || '';
    });
</script>
@endpush
