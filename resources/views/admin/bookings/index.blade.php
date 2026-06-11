<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800"><i class="bi bi-ticket-detailed text-primary me-2"></i> Manajemen Pemesanan</h1>
            <p class="text-muted">Pantau dan kelola seluruh transaksi pemesanan tiket pengguna.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Kode Booking</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Paket Trip</th>
                            <th class="py-3">Total Harga</th>
                            <th class="py-3">Pembayaran</th>
                            <th class="py-3">Status</th>
                            <th class="pe-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $booking->booking_code }}</td>
                            <td>
                                <div class="fw-bold">{{ optional($booking->user)->name ?? 'User Terhapus' }}</div>
                                <div class="small text-muted">{{ optional($booking->user)->email }}</div>
                            </td>
                            <td>
                                <div>{{ optional($booking->tripPackage)->package_name ?? 'Paket Terhapus' }}</div>
                                <div class="small text-muted">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }} • {{ $booking->participants }} Org</div>
                            </td>
                            <td class="fw-bold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td>
                                @if($booking->payment_status == 'paid')
                                    <span class="badge bg-success rounded-pill px-2 py-1">Lunas</span>
                                @elseif($booking->payment_status == 'unpaid')
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Belum Bayar</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-2 py-1">Refund</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->status == 'completed')
                                    <span class="badge bg-primary rounded-pill px-2 py-1">Selesai</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success rounded-pill px-2 py-1">Terkonfirmasi</span>
                                @elseif($booking->status == 'pending')
                                    <span class="badge bg-warning text-dark rounded-pill px-2 py-1">Pending</span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-2 py-1">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                <div class="btn-group" role="group">
                                    @if($booking->status == 'pending')
                                    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="d-inline form-acc">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="confirmed">
                                        <input type="hidden" name="payment_status" value="paid">
                                        <button type="button" class="btn btn-sm btn-success btn-acc" title="Konfirmasi & Lunas">
                                            <i class="bi bi-check-circle"></i> ACC
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="btn btn-sm btn-outline-primary" title="Update Status">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <div class="text-center py-5">
                                    <h5 class="text-muted">Belum ada data pemesanan.</h5>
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

    <!-- SweetAlert2 Confirmation -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Delete confirmation
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('.form-delete');
                    Swal.fire({
                        title: 'Hapus Pemesanan?',
                        text: "Data pesanan tiket ini akan dihapus secara permanen!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // ACC confirmation
            const accButtons = document.querySelectorAll('.btn-acc');
            accButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('.form-acc');
                    Swal.fire({
                        title: 'Konfirmasi Pesanan?',
                        text: "Pesanan ini akan di-ACC (Status: Terkonfirmasi, Pembayaran: Lunas).",
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, ACC Pesanan!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-dashboard-layout>
