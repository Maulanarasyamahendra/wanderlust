<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
  <div class="container-fluid mx-5">
    <a class="navbar-brand mb-1" href="#">
      <img src="{{ asset('assets/image/logo.svg') }}" alt="logo" width="160" height="auto" class="d-inline-block align-text-top">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <div class="navbar-nav ms-auto align-items-lg-center">
        <a href="#hero" class="nav-link fs-7 me-4 fw-normal">Home</a>
        <a href="#features" class="nav-link fs-7 me-4 fw-normal">Destinasi</a>
        <a href="#cta" class="nav-link fs-7 me-4 fw-normal">Paket Trip</a>
        <a href="#reviews" class="nav-link fs-7 me-4 fw-normal">Reviews</a>
      </div>
      <div class="d-flex align-items-center mt-3 mt-lg-0 ms-lg-4">
        @auth
          @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="fw-semibold btn btn-outline-primary me-3 px-4">Admin Dashboard</a>
          @endif
          <a href="{{ route('dashboard') }}" class="fw-semibold btn btn-login text-white me-3 px-4">Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="fw-semibold btn btn-login text-white me-3 px-4">Login</a>
          <a href="{{ route('register') }}" class="fw-semibold btn btn-register px-4">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
