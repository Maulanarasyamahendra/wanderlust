@extends('layouts.app')

@section('content')
<div class="py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('trips.index') }}">Paket Trip</a></li>
                <li class="breadcrumb-item active">{{ $tripPackage->package_name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <h1 class="mb-3">{{ $tripPackage->package_name }}</h1>
                <p class="text-muted mb-3">
                    <i class="bi bi-geo-alt-fill"></i> {{ $tripPackage->destination->name }}
                </p>

                <div class="card mb-4">
                    <div class="card-body">
                        <h5>Deskripsi Paket</h5>
                        <p>{{ $tripPackage->description }}</p>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h6><i class="bi bi-clock text-primary"></i> Durasi</h6>
                                <p>{{ $tripPackage->duration_days }} Hari</p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-people text-primary"></i> Peserta</h6>
                                <p>Maksimal {{ $tripPackage->max_participants }} Orang</p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-calendar text-primary"></i> Tersedia</h6>
                                <p>{{ \Carbon\Carbon::parse($tripPackage->available_date)->format('d M Y') }} - 
                                    {{ \Carbon\Carbon::parse($tripPackage->end_date)->format('d M Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="bi bi-check-circle text-primary"></i> Status</h6>
                                <span class="badge bg-success">{{ ucfirst($tripPackage->status) }}</span>
                            </div>
                        </div>

                        @if($tripPackage->includes)
                        <div class="mt-4">
                            <h6>Fasilitas Termasuk:</h6>
                            <ul class="list-unstyled">
                                @php
                                    $includes = explode(',', $tripPackage->includes);
                                @endphp
                                @foreach($includes as $include)
                                <li><i class="bi bi-check-circle-fill text-success"></i> {{ trim($include) }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Review & Rating</h5>
                        @forelse($tripPackage->reviews as $review)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ $review->user->name }}</strong>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0">{{ $review->review_text }}</p>
                            <small class="text-muted">
                                {{ $review->created_at->diffForHumans() }}
                            </small>
                        </div>
                        @empty
                        <p class="text-muted">Belum ada review untuk paket trip ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h3 class="text-primary text-center mb-3">
                            Rp {{ number_format($tripPackage->price, 0, ',', '.') }}
                        </h3>
                        <p class="text-center text-muted mb-4">per orang</p>

                        @auth
                        <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#bookingModal">
                            <i class="bi bi-cart-plus"></i> Pesan Sekarang
                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-box-arrow-in-right"></i> Login untuk Pesan
                        </a>
                        @endauth

                        <a href="{{ route('destinations.show', $tripPackage->destination->id) }}" 
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Kembali ke Destinasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Modal (Nanti kita buat fungsinya) -->
@if(auth()->check())
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pemesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Anda akan memesan paket: <strong>{{ $tripPackage->package_name }}</strong></p>
                <p>Total harga: <strong>Rp {{ number_format($tripPackage->price, 0, ',', '.') }}</strong></p>
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Jumlah Peserta</label>
                        <input type="number" class="form-control" min="1" max="{{ $tripPackage->max_participants }}" value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Lanjutkan Pembayaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection