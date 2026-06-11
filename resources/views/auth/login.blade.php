<x-guest-layout>
    <div class="container py-5">
        <div class="row justify-content-center align-items-center gx-4 gap-5">
            <div class="col-lg-5 col-md-7">
                <div class="">
                    <div class="card-body">
                        <img src="{{ asset('assets/image/logo.svg') }}" alt="Login Image" class="img-fluid mb-4 rounded" style="max-width: 200px; height: auto;">
                        <h1 class="h3 fw-bold">Selamat Datang!</h1>
                        <p class="text-muted mb-4">Silakan login ke akun Anda untuk melanjutkan</p>

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="bi bi-exclamation-circle"></i> Gagal Login</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if(session('status'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong><i class="bi bi-check-circle"></i> Berhasil!</strong> {{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" />
                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input id="password" type="password" name="password" required class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password Anda" />
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input id="remember_me" type="checkbox" name="remember" class="form-check-input" />
                                    <label for="remember_me" class="form-check-label">Ingat saya</label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-decoration-none text-primary">Lupa password?</a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-login fw-bold text-white pt-2 pb-2 w-100">Masuk</button>
                        </form>

                        <p class="text-center text-muted mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-semibold">Daftar sekarang</a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="h-100 ms-5 d-flex justify-content-center align-items-center">
                    <img src="{{ asset('assets/image/hero.svg') }}" alt="Travel Hero" class="img-fluid rounded mt-5 ms-5" style="height: auto; max-width: 150%;">
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
