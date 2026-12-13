@php
    $hasUnpublishedChanges = session('public_site_unpublished') || \Illuminate\Support\Facades\Cache::get('public_site_unpublished', false);
    $adminLinks = [
        ['key' => 'dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-comments', 'label' => 'Testimoni', 'badge' => $pendingTestimonialsCount ?? 0],
        ['key' => 'guestbook', 'route' => 'admin.guestbook.index', 'icon' => 'fa-book', 'label' => 'Buku Tamu', 'badge' => $unreadGuestbookCount ?? 0],
        ['key' => 'educations', 'route' => 'admin.educations.index', 'icon' => 'fa-graduation-cap', 'label' => 'Pendidikan', 'badge' => 0],
        ['key' => 'achievements', 'route' => 'admin.achievements.index', 'icon' => 'fa-award', 'label' => 'Sertifikat & Prestasi', 'badge' => 0],
        ['key' => 'skills', 'route' => 'admin.skills.index', 'icon' => 'fa-chart-bar', 'label' => 'Skills', 'badge' => 0],
        ['key' => 'projects', 'route' => 'admin.projects.index', 'icon' => 'fa-images', 'label' => 'Galeri Project', 'badge' => 0],
        ['key' => 'coding-projects', 'route' => 'admin.coding_projects.index', 'icon' => 'fa-laptop-code', 'label' => 'Project Coding', 'badge' => 0],
        ['key' => 'posts', 'route' => 'admin.posts.index', 'icon' => 'fa-newspaper', 'label' => 'Blog Posts', 'badge' => 0],
    ];
@endphp

<nav class="col-xl-2 d-none d-xl-block sidebar" aria-label="Navigasi admin">
    <div class="brand-header">
        <div class="brand-icon" aria-hidden="true">R</div>
        <div>
            <h6 class="fw-bold mb-0">Raffa Admin</h6>
            <small class="text-secondary admin-brand-caption">CMS Dashboard</small>
        </div>
    </div>

    <div class="nav flex-column">
        @if($hasUnpublishedChanges)
            <div class="alert alert-warning py-2 px-3 mx-2 mb-2 small" role="status">Perubahan belum dipublish.</div>
        @endif
        @foreach($adminLinks as $link)
            <a
                class="nav-link-custom justify-content-between {{ $active === $link['key'] ? 'active' : '' }}"
                href="{{ route($link['route']) }}"
                @if($active === $link['key']) aria-current="page" @endif
            >
                <span class="d-flex align-items-center gap-2">
                    <i class="fas {{ $link['icon'] }}" aria-hidden="true"></i>
                    <span>{{ $link['label'] }}</span>
                </span>
                @if(($link['badge'] ?? 0) > 0)
                    <span class="badge rounded-pill bg-warning text-dark fw-bold">{{ $link['badge'] }}</span>
                @endif
            </a>
        @endforeach

        <hr class="admin-nav-divider">
        <form action="{{ route('admin.public-site.publish') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="nav-link-custom w-100 text-start text-info border-0 bg-transparent">
                <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                <span>Publish website</span>
            </button>
        </form>
        <a class="nav-link-custom" href="{{ config('public-site.public_url') }}" target="_blank" rel="noopener">
            <i class="fas fa-external-link-alt" aria-hidden="true"></i>
            <span>Lihat Website</span>
        </a>
        <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="nav-link-custom w-100 text-start text-danger border-0 bg-transparent">
                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>

<div
    class="offcanvas offcanvas-start admin-offcanvas text-white"
    tabindex="-1"
    id="mobileSidebar"
    aria-labelledby="mobileSidebarLabel"
>
    <div class="offcanvas-header">
        <div>
            <h2 class="offcanvas-title h5 fw-bold mb-1" id="mobileSidebarLabel">Menu Admin</h2>
            <p class="text-secondary small mb-0">Kelola isi portfolio</p>
        </div>
        <button type="button" class="btn-close btn-close-white admin-close-trigger" data-bs-dismiss="offcanvas" aria-label="Tutup menu admin"></button>
    </div>
    <div class="offcanvas-body">
        <nav class="nav flex-column" aria-label="Navigasi admin mobile">
            @if($hasUnpublishedChanges)
                <div class="alert alert-warning py-2 px-3 mb-2 small" role="status">Perubahan belum dipublish.</div>
            @endif
            @foreach($adminLinks as $link)
                <a
                    class="nav-link-custom justify-content-between {{ $active === $link['key'] ? 'active' : '' }}"
                    href="{{ route($link['route']) }}"
                    @if($active === $link['key']) aria-current="page" @endif
                >
                    <span class="d-flex align-items-center gap-2">
                        <i class="fas {{ $link['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $link['label'] }}</span>
                    </span>
                    @if(($link['badge'] ?? 0) > 0)
                        <span class="badge rounded-pill bg-warning text-dark fw-bold">{{ $link['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            <hr class="admin-nav-divider">
            <form action="{{ route('admin.public-site.publish') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="nav-link-custom w-100 text-start text-info border-0 bg-transparent">
                    <i class="fas fa-cloud-upload-alt" aria-hidden="true"></i>
                    <span>Publish website</span>
                </button>
            </form>
            <a class="nav-link-custom" href="{{ config('public-site.public_url') }}" target="_blank" rel="noopener">
                <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                <span>Lihat Website</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="nav-link-custom w-100 text-start text-danger border-0 bg-transparent">
                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>
</div>
