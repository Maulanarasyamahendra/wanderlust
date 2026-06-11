<x-guest-layout>
    <div class="bg-register">
        <div class="row justify-content-center row-cols-1 gx-4 gap-5">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-sm border-0 mb-5 mt-5 ps-5 pe-5">
                    <div class="card-body p-4">
                        <img src="{{ asset('assets/image/logo.svg') }}" alt="Register Image" class="img-fluid mb-4 rounded" style="max-width: 200px; height: auto;">
                        <h1 class="h3 fw-bold">Buat Akun mu sekarang</h1>
                        <p class="text-muted mb-4">Daftar sekarang untuk mulai menjelajahi destinasi wisata terbaik di Indonesia</p>

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="bi bi-exclamation-circle"></i> Gagal Daftar</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan nama lengkap Anda" />
                            @error('name')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" />
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    <i class="bi bi-exclamation-circle"></i> 
                                    @if(strpos($message, 'unique') !== false)
                                        Email ini sudah terdaftar. Gunakan email lain atau <a href="{{ route('login') }}" class="text-reset text-decoration-underline">login</a>
                                    @else
                                        {{ $message }}
                                    @endif
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password" name="password" required class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" />
                            @error('password')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ketik ulang password Anda" />
                            @error('password_confirmation')
                                <div class="invalid-feedback d-block"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-login fw-bold text-white pt-2 pb-2 w-100">Daftar Sekarang</button>
                    </form>

                    <p class="text-center text-muted mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold">Login di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
