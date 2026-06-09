@extends('layouts.app')

@section('content')
<div class="py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('destinations.index') }}">Destinasi</a></li>
                <li class="breadcrumb-item active">{{ $destination->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <img src="{{ asset('storage/' . $destination->image) }}" 
                     class="img-fluid rounded shadow mb-4" 
                     alt="{{ $destination->name }}">
                
                <h1 class="mb-3">{{ $destination->name }}</h1>
                <p class="text-muted mb-3">
                    <i class="bi bi-geo-alt-fill"></i> {{ $destination->location }}
                </p>
                <span class="badge bg-primary mb-4">{{ $destination->price_range }}</span>

                <div class="mb-4">
                    <h4>Deskripsi</h4>
                    <p>{{ $destination->description }}</p>
                </div>

                <div class="mb-4">
                    <h4>Fasilitas</h4>
                    <div class="row">
                        @php
                            $facilities = explode(',', $destination->facilities);
                        @endphp
                        @foreach($facilities as $facility)
                        <div class="col-md-6 mb-2">
                            <i class="bi bi-check-circle-fill text-success"></i> {{ trim($facility) }}
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Paket Trip Tersedia</h5>
                        @forelse($destination->tripPackages as $trip)
                        <div class="border-bottom pb-3 mb-3">
                            <h6>{{ $trip->package_name }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-clock"></i> {{ $trip->duration_days }} Hari
                            </p>
                            <p class="fw-bold text-primary mb-2">
                                Rp {{ number_format($trip->price, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('trips.show', $trip->id) }}" 
                               class="btn btn-sm btn-outline-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                        @empty
                        <p class="text-muted">Belum ada paket trip untuk destinasi ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection