@extends('layouts.admin', ['active' => 'project-details'])

@section('title', 'Admin Dashboard - Detail Specs')

@push('styles')
<style>
    .card-custom { height: 100%; }
</style>
@endpush

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Project Technical Details</h3>
        <p class="text-secondary small mb-0">Kelola rincian Arsitektur Sistem, Database Schema, dan Snippet Kode untuk modal detail project.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success bg-opacity-20 text-success border-0 rounded-3 mb-4 alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-2 g-4">
        @forelse($projects as $project)
        <div class="col">
            <div class="card-custom p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $project->title }}</h5>
                            <span class="text-secondary small">{{ $project->year }} · {{ ucfirst($project->category) }}</span>
                        </div>
                        @if($project->projectDetail)
                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-30 px-2 py-1 rounded-2"><i class="fas fa-check me-1"></i> [VERIFIED] Detail Ada</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-30 px-2 py-1 rounded-2">Belum Diisi</span>
                        @endif
                    </div>

                    @if($project->projectDetail)
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @if($project->projectDetail->system_architecture) <span class="badge bg-indigo bg-opacity-20 text-indigo border border-indigo border-opacity-20" style="background: rgba(99,102,241,0.15); color: #a5b4fc;">Architecture</span> @endif
                        @if($project->projectDetail->database_schema) <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-20">DB Schema</span> @endif
                        @if($project->projectDetail->code_snippets) <span class="badge bg-purple bg-opacity-20 text-purple border border-purple border-opacity-20" style="background: rgba(168,85,247,0.15); color: #d8b4fe;">Code Snippet</span> @endif
                    </div>
                    @endif
                </div>

                <div class="pt-3 border-top border-secondary border-opacity-20 mt-3">
                    <a href="{{ route('admin.project-details.edit', $project->id) }}" class="btn btn-sm btn-primary px-3 rounded-2" style="background: var(--primary); border: none;">
                        <i class="fas fa-edit me-1"></i> {{ $project->projectDetail ? 'Edit Technical Specs' : 'Tambah Technical Specs' }}
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card-custom p-4 text-center text-secondary">
                <i class="fas fa-layer-group fa-2x mb-3 d-block opacity-50" aria-hidden="true"></i>
                Belum ada project coding. Tambahkan project coding terlebih dahulu untuk mengisi detail teknis.
            </div>
        </div>
        @endforelse
    </div>
@endsection
