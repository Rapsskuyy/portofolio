@extends('layouts.admin', ['active' => 'guestbook'])

@section('title', 'Admin Dashboard - Buku Tamu')

@section('content')
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Manajemen Buku Tamu</h3>
        <p class="text-secondary small mb-0">Daftar pesan dan salam dari pengunjung portfolio Anda.</p>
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
                        <th>Waktu</th>
                        <th>Pengirim</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr>
                            <td data-label="Waktu"><span class="text-secondary small">{{ $msg->created_at ? $msg->created_at->format('d/m/Y H:i') : '-' }}</span></td>
                            <td class="admin-table-primary" data-label="Pengirim"><div class="fw-bold">{{ $msg->name }}</div></td>
                            <td data-label="Email"><span class="text-secondary small admin-break-text">{{ $msg->email ?? '-' }}</span></td>
                            <td data-label="Pesan">
                                <div style="max-width: 400px;" class="text-truncate text-white-50" title="{{ $msg->message }}">
                                    {{ $msg->message }}
                                </div>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    <form action="{{ route('admin.guestbook.delete', $msg) }}" method="POST" onsubmit="return confirm('Hapus pesan buku tamu ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus">
                                            <i class="fas fa-trash me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="admin-empty-row">
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="fas fa-book-open fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada pesan di buku tamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
