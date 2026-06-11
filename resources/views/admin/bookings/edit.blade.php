<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="bi bi-pencil-square text-primary me-2"></i> Update Status Pemesanan
            </h1>
            <p class="text-muted">Perbarui status transaksi dan pembayaran pesanan tiket ini.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <!-- Detail Singkat -->
                    <div class="bg-light p-3 rounded-3 mb-4">
                        <div class="row text-sm">
                            <div class="col-md-6 mb-2">
                                <span class="text-muted d-block">Kode Booking:</span>
                                <span class="fw-bold text-primary">{{ $booking->booking_code }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted d-block">Pelanggan:</span>
                                <span class="fw-bold">{{ optional($booking->user)->name ?? '-' }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted d-block">Paket Trip:</span>
                                <span class="fw-bold">{{ optional($booking->tripPackage)->package_name ?? '-' }}</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <span class="text-muted d-block">Total Harga:</span>
                                <span class="fw-bold text-success">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="payment_status" class="form-select @error('payment_status') is-invalid @enderror" id="payment_status" required>
                                        <option value="unpaid" {{ old('payment_status', $booking->payment_status) == 'unpaid' ? 'selected' : '' }}>Belum Dibayar (Unpaid)</option>
                                        <option value="paid" {{ old('payment_status', $booking->payment_status) == 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                                        <option value="refunded" {{ old('payment_status', $booking->payment_status) == 'refunded' ? 'selected' : '' }}>Dana Dikembalikan (Refunded)</option>
                                    </select>
                                    <label for="payment_status">Status Pembayaran <span class="text-danger">*</span></label>
                                    @error('payment_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" id="status" required>
                                        <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                                        <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Terkonfirmasi (Confirmed)</option>
                                        <option value="completed" {{ old('status', $booking->status) == 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                                        <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                                    </select>
                                    <label for="status">Status Pemesanan <span class="text-danger">*</span></label>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i> Perbarui Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form Validation Bootstrap 5
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</x-dashboard-layout>
