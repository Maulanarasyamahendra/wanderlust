<x-dashboard-layout>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Riwayat Pemesanan</h1>
            <p class="text-muted mb-0">Pantau status pesanan tiket perjalanan Anda di sini.</p>
        </div>
        <a href="{{ route('dashboard.bookings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Pesan Tiket Baru
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-3 p-md-4">
            <form action="{{ route('dashboard.bookings') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0 bg-light" placeholder="Cari Kode Booking atau Nama Paket..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select bg-light">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Terkonfirmasi</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3 d-grid d-md-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                    <a href="{{ route('dashboard.bookings') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Pemesanan</th>
                            <th class="py-3">Paket & Destinasi</th>
                            <th class="py-3">Detail Keberangkatan</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="pe-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-primary mb-1 d-block"><i class="bi bi-hash"></i>{{ $booking->booking_code }}</span>
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> {{ $booking->created_at->format('d M Y, H:i') }}</small>
                            </td>
                            <td>
                                <strong class="text-dark d-block mb-1">{{ optional($booking->tripPackage)->package_name ?? 'Paket Terhapus' }}</strong>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-geo-alt me-1"></i>{{ optional(optional($booking->tripPackage)->destination)->name }}</span>
                            </td>
                            <td>
                                <span class="d-block mb-1"><i class="bi bi-calendar-check me-1 text-primary"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</span>
                                <small class="text-muted"><i class="bi bi-people me-1"></i> {{ $booking->participants }} Peserta</small>
                            </td>
                            <td>
                                <strong class="text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                @if($booking->status == 'confirmed')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2"><i class="bi bi-check-circle me-1"></i> Terkonfirmasi</span>
                                @elseif($booking->status == 'pending')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3 py-2"><i class="bi bi-hourglass-split me-1"></i> Pending</span>
                                @elseif($booking->status == 'completed')
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3 py-2"><i class="bi bi-flag-fill me-1"></i> Selesai</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2"><i class="bi bi-x-circle me-1"></i> Dibatalkan</span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#bookingDetailModal{{ $booking->id }}">
                                    <i class="bi bi-receipt me-1"></i> Detail
                                </button>
                                
                                <!-- Modal Detail Booking (E-Ticket Style) -->
                                <div class="modal fade" id="bookingDetailModal{{ $booking->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4 text-start overflow-hidden">
                                            <!-- Ticket Header -->
                                            <div class="modal-header bg-primary text-white border-0 p-4 pb-5" style="position: relative;">
                                                <div>
                                                    <h5 class="modal-title fw-bold mb-1"><i class="bi bi-ticket-perforated me-2"></i> E-Ticket WanderLust</h5>
                                                    <p class="mb-0 text-white-50 small">Kode Booking: {{ $booking->booking_code }}</p>
                                                </div>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                
                                                <!-- Ticket notch effect -->
                                                <div style="position: absolute; bottom: -15px; left: -15px; width: 30px; height: 30px; background-color: white; border-radius: 50%;"></div>
                                                <div style="position: absolute; bottom: -15px; right: -15px; width: 30px; height: 30px; background-color: white; border-radius: 50%;"></div>
                                            </div>
                                            
                                            <!-- Ticket Body -->
                                            <div class="modal-body p-4 pt-4 position-relative" style="border-top: 2px dashed #e2e8f0;">
                                                <div class="text-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-1">{{ optional($booking->tripPackage)->package_name }}</h4>
                                                    <span class="badge bg-light text-secondary border"><i class="bi bi-geo-alt me-1"></i> {{ optional(optional($booking->tripPackage)->destination)->name }}</span>
                                                </div>
                                                
                                                <div class="row g-3 mb-4">
                                                    <div class="col-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <span class="d-block text-muted small mb-1">Tgl Pemesanan</span>
                                                            <span class="fw-semibold text-dark">{{ $booking->created_at->format('d M Y') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <span class="d-block text-muted small mb-1">Tgl Keberangkatan</span>
                                                            <span class="fw-semibold text-primary">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <span class="d-block text-muted small mb-1">Peserta</span>
                                                            <span class="fw-semibold text-dark"><i class="bi bi-people me-1"></i> {{ $booking->participants }} Orang</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <span class="d-block text-muted small mb-1">Status Pembayaran</span>
                                                            @if($booking->payment_status == 'paid')
                                                                <span class="fw-semibold text-success"><i class="bi bi-check-circle me-1"></i> Lunas</span>
                                                            @else
                                                                <span class="fw-semibold text-warning"><i class="bi bi-clock me-1"></i> Menunggu</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <span class="text-muted d-block mb-1 small fw-bold text-uppercase">Catatan Tambahan:</span>
                                                    <div class="p-3 bg-light rounded-3 text-secondary small border-start border-3 border-primary">
                                                        {{ $booking->notes ?: 'Tidak ada catatan khusus.' }}
                                                    </div>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between align-items-center bg-primary bg-opacity-10 p-3 rounded-4 border border-primary border-opacity-25">
                                                    <div>
                                                        <span class="d-block text-primary small fw-bold text-uppercase mb-1">Total Pembayaran</span>
                                                        <span class="badge {{ $booking->status == 'confirmed' ? 'bg-success' : ($booking->status == 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">Status: {{ ucfirst($booking->status) }}</span>
                                                    </div>
                                                    <span class="fw-bold text-primary fs-3">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="text-center py-5">
                                    <i class="bi bi-ticket-detailed text-muted mb-3 d-block" style="font-size: 4rem;"></i>
                                    <h4 class="fw-bold text-dark">Tidak Ada Pemesanan</h4>
                                    <p class="text-muted mb-4">Anda belum memiliki riwayat pemesanan yang sesuai dengan pencarian Anda.</p>
                                    <a href="{{ route('dashboard.bookings.create') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">Mulai Pesan Sekarang</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($bookings->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
