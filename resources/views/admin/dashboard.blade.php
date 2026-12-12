@extends('layouts.admin', ['active' => 'dashboard'])

@section('title', 'Admin Dashboard - Testimonials')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Manajemen Testimoni</h3>
        <p class="text-secondary small mb-0">Moderasi testimoni pengunjung yang masuk sebelum dipublikasikan ke halaman portfolio.</p>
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
                        <th>Pengirim</th>
                        <th>Email</th>
                        <th>Rating</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($testimonials as $testimonial)
                        <tr>
                            <td class="admin-table-primary" data-label="Pengirim">
                                <div class="fw-bold">{{ $testimonial->name }}</div>
                                <div class="text-secondary small">{{ $testimonial->position ?? 'Pengunjung Web' }}</div>
                            </td>
                            <td data-label="Email"><span class="text-secondary small admin-break-text">{{ $testimonial->email }}</span></td>
                            <td data-label="Rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-secondary opacity-25' }}" style="font-size: 12px;"></i>
                                @endfor
                            </td>
                            <td data-label="Pesan">
                                <div style="max-width: 300px;" class="text-truncate text-white-50" title="{{ $testimonial->message }}">
                                    {{ $testimonial->message }}
                                </div>
                            </td>
                            <td data-label="Status">
                                @if($testimonial->is_approved)
                                    <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-30 px-2 py-1 rounded-2">Published</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-30 px-2 py-1 rounded-2">Pending</span>
                                @endif
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    @if(!$testimonial->is_approved)
                                        <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-2 me-1" title="Publish">
                                                <i class="fas fa-check me-1"></i> Publish
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.testimonials.reject', $testimonial) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-warning rounded-2 me-1" title="Unpublish">
                                                <i class="fas fa-times me-1"></i> Unpublish
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.testimonials.delete', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus" aria-label="Hapus testimoni {{ $testimonial->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fas fa-comments fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada testimoni masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-25">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
@endsection
