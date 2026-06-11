@extends('layouts.app')

@section('content')
<div class="py-5">
    <div class="container">
        <h1 class="mb-4"><i class="bi bi-geo-alt-fill text-primary"></i> Destinasi Wisata</h1>
        <p class="lead mb-5">Jelajahi keindahan destinasi wisata terbaik di Indonesia</p>

        <div class="row">
            @forelse($destinations as $destination)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm hover-shadow">
                    <img src="{{ asset('storage/' . $destination->image) }}"
                         class="card-img-top"
                         alt="{{ $destination->name }}"
                         style="height: 250px; object-fit: cover; width: 100%;">
                    <div class="card-body d-flex flex-column flex-grow-1">
                        <h5 class="card-title">{{ $destination->name }}</h5>
                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt"></i> {{ $destination->location }}
                        </p>
                        <p class="card-text mb-3">{{ Str::limit($destination->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="badge bg-primary">{{ $destination->price_range }}</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 mt-auto">
                        <a href="{{ route('destinations.show', $destination->id) }}"
                           class="btn btn-primary w-100">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> Belum ada destinasi yang tersedia.
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $destinations->links() }}
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
    transition: all 0.3s ease;
}
</style>
@endsection
