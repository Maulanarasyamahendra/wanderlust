<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800"><i class="bi bi-compass text-primary me-2"></i> Jelajahi Destinasi</h1>
            <p class="text-muted">Temukan paket perjalanan terbaik untuk petualangan Anda selanjutnya.</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('trips.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Harga Minimum</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="min_price" class="form-control bg-light" placeholder="0" value="{{ request('min_price') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Harga Maksimum</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" name="max_price" class="form-control bg-light" placeholder="0" value="{{ request('max_price') }}">
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('trips.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Trip Packages Grid -->
    <div class="row">
        @forelse($tripPackages as $trip)
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden" style="transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 .125rem .25rem rgba(0,0,0,.075)';">
                <!-- Placeholder Image -->
                <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=600&h=400&fit=crop" class="card-img-top" alt="{{ $trip->package_name }}" style="height: 220px; object-fit: cover;">

                <div class="card-body d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><i class="bi bi-geo-alt me-1"></i> {{ optional($trip->destination)->name ?? 'Destinasi Global' }}</span>
                        <span class="fw-bold text-success fs-5">Rp {{ number_format($trip->price, 0, ',', '.') }}</span>
                    </div>
                    <h4 class="card-title fw-bold mb-2 text-dark">{{ $trip->package_name }}</h4>
                    <p class="card-text text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">{{ Str::limit($trip->description, 120) }}</p>

                    <div class="d-flex justify-content-between align-items-center mt-auto border-top pt-3">
                        <div class="d-flex flex-column">
                            <span class="small text-muted mb-1"><i class="bi bi-clock me-1"></i> {{ $trip->duration_days }} Hari</span>
                            <span class="small text-muted"><i class="bi bi-people me-1"></i> Kuota: {{ $trip->max_participants }} Org</span>
                        </div>
                        <a href="{{ route('dashboard.bookings.create', ['package' => $trip->id]) }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                            Pesan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0">
                <i class="bi bi-search" style="font-size: 4rem; color: #e2e8f0;"></i>
                <h4 class="mt-4 fw-bold text-gray-800">Tidak Ada Paket Perjalanan</h4>
                <p class="text-muted mb-0">Maaf, kami belum menemukan paket perjalanan yang sesuai dengan kriteria pencarian Anda.</p>
                <a href="{{ route('trips.index') }}" class="btn btn-outline-primary mt-3 rounded-pill px-4">Tampilkan Semua Paket</a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tripPackages->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $tripPackages->links() }}
    </div>
    @endif
</x-dashboard-layout>
