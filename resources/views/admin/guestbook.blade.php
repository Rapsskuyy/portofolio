@extends('layouts.admin', ['active' => 'guestbook'])

@section('title', 'Admin Dashboard - Buku Tamu')

@section('content')
    <div class="admin-page-header mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Buku Tamu</h3>
            <p class="text-secondary small mb-0">Daftar pesan pribadi dari pengunjung portfolio Anda.</p>
        </div>
        @if(($unreadCount ?? 0) > 0)
            <form action="{{ route('admin.guestbook.read-all') }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="btn btn-outline-info px-3 py-2 rounded-3">
                    <i class="fas fa-check-double me-2"></i> Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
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
                        <th>Status</th>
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
                            <td data-label="Status">
                                @if($msg->read_at === null)
                                    <span class="badge bg-warning bg-opacity-20 text-warning border border-warning border-opacity-30 px-2 py-1 rounded-2">Baru</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-20 text-secondary border border-secondary border-opacity-30 px-2 py-1 rounded-2">Dibaca</span>
                                @endif
                            </td>
                            <td class="admin-table-primary" data-label="Pengirim"><div class="fw-bold">{{ $msg->name }}</div></td>
                            <td data-label="Email"><span class="text-secondary small admin-break-text">{{ $msg->email ?? '-' }}</span></td>
                            <td data-label="Pesan">
                                <div style="max-width: 400px;" class="text-truncate text-white-50" title="{{ $msg->message }}">
                                    {{ $msg->message }}
                                </div>
                            </td>
                            <td class="text-end" data-label="Aksi">
                                <div class="admin-row-actions">
                                    @if($msg->read_at === null)
                                        <form action="{{ route('admin.guestbook.read', $msg) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-2 me-1" title="Tandai sudah dibaca">
                                                <i class="fas fa-check me-1"></i> Dibaca
                                            </button>
                                        </form>
                                    @endif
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
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="fas fa-book-open fa-3x mb-3 d-block opacity-40"></i>
                                Belum ada pesan di buku tamu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="p-3 border-top border-secondary border-opacity-25">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
@endsection
