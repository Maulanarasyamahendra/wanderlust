@extends('layouts.app')

@section('content')
<div class="py-5">
    <div class="container">
        <h1 class="mb-4"><i class="bi bi-suitcase-lg text-primary"></i> Paket Trip</h1>
        <p class="lead mb-5">Pilih paket trip yang sesuai dengan impianmu</p>

        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('trips.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Harga Minimum</label>
                            <input type="number" name="min_price" class="form-control" 
                                   placeholder="Rp" value="{{ request('min_price') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Harga Maksimum</label>
                            <input type="number" name="max_price" class="form-control" 
                                   placeholder="Rp" value="{{ request('max_price') }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="{{ route('trips.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Trip Packages -->
        <div class="row">
            @forelse($tripPackages as $trip)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $trip->package_name }}</h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt"></i> {{ $trip->destination->name }}
                        </p>
                        <p class="card-text">{{ Str::limit($trip->description, 80) }}</p>
                        
                        <div class="mb-3">
                            <span class="badge bg-info text-dark">
                                <i class="bi bi-clock"></i> {{ $trip->duration_days }} Hari
                            </span>
                            <span class="badge bg-secondary">
                                <i class="bi bi-people"></i> Max {{ $trip->max_participants }} Orang
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Harga per orang</small>
                                <h5 class="text-primary mb-0">
                                    Rp {{ number_format($trip->price, 0, ',', '.') }}
                                </h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <a href="{{ route('trips.show', $trip->id) }}" 
                           class="btn btn-primary w-100">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Belum ada paket trip yang tersedia.
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $tripPackages->links() }}
        </div>
    </div>
</div>
@endsection