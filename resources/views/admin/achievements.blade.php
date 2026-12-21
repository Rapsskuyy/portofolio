@extends('layouts.admin', ['active' => 'achievements'])

@section('title', 'Admin Dashboard - Sertifikat & Prestasi')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Sertifikat, Magang &amp; Surat Rekomendasi</h3>
            <p class="text-secondary small mb-0">Kelola sertifikat olimpiade, surat keterangan selesai magang, dan surat rekomendasi sekolah/kantor untuk berkas beasiswa.</p>
        </div>
        <button class="btn btn-primary px-3 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#addAchievementModal" style="background: var(--primary); border: none;">
            <i class="fas fa-plus me-2"></i> Tambah Dokumen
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

    @php
        $categoryLabels = [
            'olympiad' => ['Olimpiade', 'info'],
            'internship' => ['Magang', 'success'],
            'recommendation' => ['Surat Rekomendasi', 'warning'],
            'certification' => ['Sertifikasi', 'primary'],
            'academic' => ['Akademik', 'secondary'],
        ];
    @endphp

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table table-dark-custom admin-mobile-table align-middle">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penerbit / Instansi</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($achievements as $achievement)
                        @php [$catLabel, $catTone] = $categoryLabels[$achievement->category] ?? ['Sertifikasi', 'secondary']; @endphp
                        <tr>
                            <td class="admin-table-primary" data-label="Judul">
                                <div class="fw-bold">{{ $achievement->title }}</div>
                                @if($achievement->credential_url)
                                    <a href="{{ $achievement->credential_url }}" target="_blank" rel="noopener noreferrer" class="small text-info text-decoration-none">
                                        <i class="fas fa-external-link-alt me-1"></i>Lihat Dokumen
                                    </a>
                                @endif
                            </td>
                            <td data-label="Penerbit">{{ $achievement->issuer }}</td>
                            <td data-label="Kategori">
                                <span class="badge bg-{{ $catTone }} bg-opacity-20 border border-{{ $catTone }} text-{{ $catTone }} px-2 py-1 rounded-2">{{ $catLabel }}</span>
                            </td>
                            <td data-label="Tahun"><span class="text-secondary small">{{ $achievement->issued_date ?: '-' }}</span></td>
                            <td data-label="Urutan"><span class="badge bg-secondary bg-opacity-25 text-light px-2 py-1">{{ $achievement->order ?? 0 }}</span></td>
                            <td data-label="Status">
                                @if($achievement->is_visible)
                                    <span class="badge bg-success bg-opacity-20 text-success border border-success px-2 py-1 rounded-2">Tampil</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-secondary px-2 py-1 rounded-2">Disembunyikan</span>
                                @endif
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-light rounded-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editAchievementModal"
                                        data-action="{{ route('admin.achievements.update', $achievement->id) }}"
                                        data-title="{{ $achievement->title }}"
                                        data-title-id="{{ $achievement->title_id }}"
                                        data-issuer="{{ $achievement->issuer }}"
                                        data-issuer-id="{{ $achievement->issuer_id }}"
                                        data-category="{{ $achievement->category }}"
                                        data-issued-date="{{ $achievement->issued_date }}"
                                        data-description="{{ $achievement->description }}"
                                        data-description-id="{{ $achievement->description_id }}"
                                        data-credential-url="{{ $achievement->credential_url }}"
                                        data-order="{{ $achievement->order ?? 0 }}"
                                        data-visible="{{ $achievement->is_visible ? '1' : '0' }}"
                                    >
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.achievements.delete', $achievement->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" aria-label="Hapus {{ $achievement->title }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="7" class="text-center py-5 text-secondary">
                                <i class="fas fa-award fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada sertifikat atau surat rekomendasi. Klik <strong>Tambah Dokumen</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('admin.partials.achievement_modals')
@endsection

@push('scripts')
<script>
    document.getElementById('editAchievementModal')?.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        if (!trigger) return;

        document.getElementById('editAchievementForm').action = trigger.dataset.action || '';
        document.getElementById('editAchTitle').value = trigger.dataset.title || '';
        document.getElementById('editAchTitleId').value = trigger.dataset.titleId || '';
        document.getElementById('editAchIssuer').value = trigger.dataset.issuer || '';
        document.getElementById('editAchIssuerId').value = trigger.dataset.issuerId || '';
        document.getElementById('editAchCategory').value = trigger.dataset.category || 'certification';
        document.getElementById('editAchDate').value = trigger.dataset.issuedDate || '';
        document.getElementById('editAchOrder').value = trigger.dataset.order ?? '0';
        document.getElementById('editAchFile').value = '';
        document.getElementById('editAchUrl').value = trigger.dataset.credentialUrl || '';
        const currentLink = document.getElementById('editAchCurrentLink');
        if (currentLink) {
            const url = trigger.dataset.credentialUrl || '';
            currentLink.hidden = !url;
            if (url) currentLink.href = url;
        }
        document.getElementById('editAchDesc').value = trigger.dataset.description || '';
        document.getElementById('editAchDescId').value = trigger.dataset.descriptionId || '';
        document.getElementById('editAchVisible').checked = trigger.dataset.visible === '1';
    });
</script>
@endpush
