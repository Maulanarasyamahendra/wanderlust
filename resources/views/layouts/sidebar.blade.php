<!-- Sidebar -->
<aside class="sidebar bg-light border-end" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0; overflow-y: auto;">
    <div class="p-4 border-bottom">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('assets/image/logo.svg') }}" alt="logo" style="max-width: 180px; height: auto;">
        </a>
    </div>

    <nav class="p-4">
        <div class="mb-4">
            <p class="text-muted small fw-bold text-uppercase mb-3 px-2">Menu Utama</p>
            @if(auth()->user()->isAdmin())
                <!-- Admin Menu -->
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.dashboard') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i> <span class="fw-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.destinations.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.destinations.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-geo-alt me-3 fs-5"></i> <span class="fw-medium">Kelola Destinasi</span>
                </a>
                <a href="{{ route('admin.trip-packages.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.trip-packages.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-box me-3 fs-5"></i> <span class="fw-medium">Kelola Paket</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.bookings.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-bookmark-check me-3 fs-5"></i> <span class="fw-medium">Kelola Pemesanan</span>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.reviews.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-star-fill me-3 fs-5"></i> <span class="fw-medium">Kelola Ulasan</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('admin.users.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-people me-3 fs-5"></i> <span class="fw-medium">Kelola Pengguna</span>
                </a>
            @else
                <!-- User Menu -->
                <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i> <span class="fw-medium">Dashboard</span>
                </a>
                <a href="{{ route('trips.index') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('trips.*') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-compass me-3 fs-5"></i> <span class="fw-medium">Jelajahi Destinasi</span>
                </a>
                <a href="{{ route('dashboard.bookings.create') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard.bookings.create') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-ticket-perforated me-3 fs-5"></i> <span class="fw-medium">Pesan Tiket</span>
                </a>
                <a href="{{ route('dashboard.bookings') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard.bookings') && !request()->routeIs('dashboard.bookings.create') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-clock-history me-3 fs-5"></i> <span class="fw-medium">Riwayat Pemesanan</span>
                </a>
            @endif
        </div>

        <hr class="my-4 border-secondary opacity-25">

        <div class="mb-4">
            <p class="text-muted small fw-bold text-uppercase mb-3 px-2">Akun & Bantuan</p>
            @if(!auth()->user()->isAdmin())
                <a href="{{ route('dashboard.reviews') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard.reviews') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-star me-3 fs-5"></i> <span class="fw-medium">Ulasan Saya</span>
                </a>
            @endif
            <a href="{{ route('dashboard.profile') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard.profile') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                <i class="bi bi-person me-3 fs-5"></i> <span class="fw-medium">Profil & Pengaturan</span>
            </a>
            @if(!auth()->user()->isAdmin())
                <a href="{{ route('dashboard.faq') }}" class="nav-link d-flex align-items-center mb-2 px-3 py-2 rounded-3 {{ request()->routeIs('dashboard.faq') ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}">
                    <i class="bi bi-question-circle me-3 fs-5"></i> <span class="fw-medium">Bantuan / FAQ</span>
                </a>
            @endif
        </div>

        <hr class="my-3">

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link text-danger d-flex align-items-center w-100 px-3 py-2 rounded border-0 bg-transparent">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </nav>
</aside>
<!-- End Sidebar -->
