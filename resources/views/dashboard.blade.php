<x-dashboard-layout>
    <!-- Welcome Section -->
    <div class="welcome-section mb-5">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h1 class="mb-2">Halloo Brooo, {{ auth()->user()->name }}!</h1>
                <p class="mb-0">Kelola pemesanan, ulasan, dan preferensi perjalanan Anda dengan mudah</p>
            </div>
            <div class="text-end d-none d-lg-block">
                <img src="{{ asset('assets/image/herodasboard.svg') }}" alt="Dashboard Hero Image" class="img-fluid" style="max-width: 250px; height: auto;">
            </div>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row mb-5" id="stats-row">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card ">
                <div class="stat-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div class="stat-label">Pemesanan Aktif</div>
                <h3>{{ $pemesananAktif }}</h3>
                <div class="stat-change positive">
                    <i class="bi bi-arrow-up"></i> 0% dari bulan lalu
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card ">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-label">Perjalanan Selesai</div>
                <div class="stat-value">0</div>
                <div class="stat-change positive">
                    <i class="bi bi-arrow-up"></i> 0% dari bulan lalu
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card ">
                <div class="stat-icon">
                    <i class="bi bi-star"></i>
                </div>
                <div class="stat-label">Rating Diberikan</div>
                <div class="stat-value">0</div>
                <div class="stat-change">
                    <i class="bi bi-heart"></i> 0 ulasan
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card  ">
                <div class="stat-icon">
                    <i class="bi bi-heart"></i>
                </div>
                <div class="stat-label">Di Wishlist</div>
                <div class="stat-value">0</div>
                <div class="stat-change">
                    <i class="bi bi-bookmark"></i> destinasi favorit
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="row mb-5">
        <!-- Booking History -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>
                        <i class="bi bi-calendar-event me-2" style="color: var(--info-color);"></i>
                        Riwayat Pemesanan Terbaru
                    </h5>
                    <a href="#" class="text-decoration-none" style="color: var(--primary-color); font-size: 0.9rem;">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr>
                                    <th>Destinasi</th>
                                    <th>Tanggal</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                                @forelse($recentBookings as $booking)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <strong>{{ optional($booking->tripPackage)->name ?? 'Paket Terhapus' }}</strong>
                                                <br>
                                                <small class="text-muted">{{ optional(optional($booking->tripPackage)->destination)->name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($booking->status == 'confirmed')
                                            <span class="badge bg-success">Terkonfirmasi</span>
                                        @elseif($booking->status == 'pending')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($booking->status == 'completed')
                                            <span class="badge bg-primary">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#bookingDetailModal{{ $booking->id }}">
                                            Detail
                                        </button>
                                        
                                        <!-- Modal Detail Booking -->
                                        <div class="modal fade" id="bookingDetailModal{{ $booking->id }}" tabindex="-1" aria-labelledby="bookingDetailModalLabel{{ $booking->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="bookingDetailModalLabel{{ $booking->id }}">Detail Pemesanan #{{ $booking->booking_code }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <strong>Paket:</strong> {{ optional($booking->tripPackage)->name }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Destinasi:</strong> {{ optional(optional($booking->tripPackage)->destination)->name }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Tanggal Berangkat:</strong> {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Jumlah Peserta:</strong> {{ $booking->participants }} Orang
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Total Harga:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Status Pemesanan:</strong> {{ ucfirst($booking->status) }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Status Pembayaran:</strong> {{ ucfirst($booking->payment_status) }}
                                                        </div>
                                                        <div class="mb-3">
                                                            <strong>Catatan:</strong> <br>
                                                            {{ $booking->notes ?? '-' }}
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada pemesanan.</td>
                                </tr>
                                @endforelse
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5>
                        <i class="bi bi-person-circle me-2" style="color: var(--primary-color);"></i>
                        Profil Saya
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-circle mx-auto mb-3" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-fill" style="font-size: 2.5rem; color: var(--primary-color);"></i>
                        </div>
                        <h6 class="fw-bold">{{ auth()->user()->name }}</h6>
                        <p class="text-muted small mb-0">Member aktif</p>
                    </div>

                    <div class="profile-info-row">
                        <span class="profile-label">Email</span>
                        <span class="profile-value">{{ auth()->user()->email }}</span>
                    </div>

                    <div class="profile-info-row">
                        <span class="profile-label">Tergabung</span>
                        <span class="profile-value">{{ auth()->user()->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="profile-info-row">
                        <span class="profile-label">Status</span>
                        <span class="profile-value">
                            <span class="badge" style="background-color: var(--primary-light); color: var(--primary-color);">Aktif</span>
                        </span>
                    </div>

                    <div class="mt-4 pt-3">
                        <a href="{{ route('profile.edit') }}" class="btn btn-modern primary w-100">
                            <i class="bi bi-pencil me-2"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="row">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5>
                        <i class="bi bi-lightning me-2" style="color: var(--secondary-color);"></i>
                        Akses Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="text-decoration-none p-3 rounded text-center d-block" style="background-color: var(--gray-50); transition: all 0.3s ease;">
                                <i class="bi bi-search" style="font-size: 1.5rem; color: var(--info-color); display: block; margin-bottom: 0.5rem;"></i>
                                <small class="text-dark fw-semibold d-block">Cari Destinasi</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="text-decoration-none p-3 rounded text-center d-block" style="background-color: var(--gray-50); transition: all 0.3s ease;">
                                <i class="bi bi-bookmark" style="font-size: 1.5rem; color: var(--warning-color); display: block; margin-bottom: 0.5rem;"></i>
                                <small class="text-dark fw-semibold d-block">Wishlist Saya</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="text-decoration-none p-3 rounded text-center d-block" style="background-color: var(--gray-50); transition: all 0.3s ease;">
                                <i class="bi bi-chat-dots" style="font-size: 1.5rem; color: var(--success-color); display: block; margin-bottom: 0.5rem;"></i>
                                <small class="text-dark fw-semibold d-block">Chat Support</small>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="#" class="text-decoration-none p-3 rounded text-center d-block" style="background-color: var(--gray-50); transition: all 0.3s ease;">
                                <i class="bi bi-card-text" style="font-size: 1.5rem; color: var(--secondary-color); display: block; margin-bottom: 0.5rem;"></i>
                                <small class="text-dark fw-semibold d-block">Pembayaran</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
