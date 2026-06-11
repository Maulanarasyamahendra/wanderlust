<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Pesan Tiket Perjalanan</h1>
            <p class="text-muted">Pilih destinasi impian Anda dan mulai petualangan baru.</p>
        </div>
        <a href="{{ route('trips.index') }}" class="btn btn-outline-primary d-none d-md-inline-block">
            <i class="bi bi-compass me-2"></i> Jelajahi Destinasi
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <form id="bookingForm">
                        @csrf
                        
                        <!-- Destinasi Dropdown (Searchable visual) -->
                        <div class="mb-4">
                            <label for="trip_package_id" class="form-label fw-bold">Pilih Destinasi / Paket <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg" id="trip_package_id" name="trip_package_id" required>
                                <option value="" selected disabled>-- Cari atau Pilih Paket Perjalanan --</option>
                                @foreach($packages as $package)
                                    <!-- Attach price to data attribute for calculation -->
                                    <option value="{{ $package->id }}" data-price="{{ $package->price }}" {{ request('package') == $package->id ? 'selected' : '' }}>
                                        {{ $package->package_name }} - {{ optional($package->destination)->name }} (Rp {{ number_format($package->price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Silakan pilih destinasi perjalanan.</div>
                        </div>

                        <div class="row">
                            <!-- Tanggal Keberangkatan -->
                            <div class="col-md-6 mb-4">
                                <label for="booking_date" class="form-label fw-bold">Tanggal Keberangkatan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-lg" id="booking_date" name="booking_date" required>
                                <div class="invalid-feedback" id="dateError">Pilih tanggal keberangkatan yang valid (tidak boleh di masa lalu).</div>
                            </div>

                            <!-- Jumlah Orang -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Jumlah Orang <span class="text-danger">*</span></label>
                                <div class="input-group input-group-lg">
                                    <button class="btn btn-outline-secondary" type="button" id="btn-minus"><i class="bi bi-dash"></i></button>
                                    <input type="number" class="form-control text-center" id="participants" name="participants" value="1" min="1" max="10" required>
                                    <button class="btn btn-outline-secondary" type="button" id="btn-plus"><i class="bi bi-plus"></i></button>
                                </div>
                                <div class="form-text">Maksimal 10 orang per pemesanan.</div>
                            </div>
                        </div>

                        <!-- Catatan Opsional -->
                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Misal: Permintaan makanan khusus, kursi berdampingan, dll."></textarea>
                        </div>

                        <!-- Estimasi Harga Box -->
                        <div class="bg-light p-4 rounded-4 mb-4 border" id="estimationBox" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Harga per orang</span>
                                <span class="fw-bold" id="pricePerPerson">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Jumlah peserta</span>
                                <span class="fw-bold"><span id="participantCountDisplay">1</span>x</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-5">Total Estimasi Harga</span>
                                <span class="fw-bold fs-4 text-primary" id="totalPriceDisplay">Rp 0</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-outline-secondary px-4 me-md-2" id="btnCalculate">Kalkulasi Estimasi Harga</button>
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" id="btnSubmit">
                                <span id="submitText">Pesan Sekarang</span>
                                <span id="submitSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Success Summary -->
    <div class="modal fade" id="successModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 text-center p-4">
                <div class="modal-body">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h3 class="fw-bold mb-2">Pemesanan Berhasil!</h3>
                    <p class="text-muted mb-4">Terima kasih, tiket perjalanan Anda telah berhasil dipesan.</p>
                    
                    <div class="bg-light p-3 rounded-3 text-start mb-4">
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Kode Booking</div>
                            <div class="col-7 fw-bold" id="summaryCode"></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Destinasi</div>
                            <div class="col-7 fw-bold" id="summaryDestination"></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Tanggal</div>
                            <div class="col-7 fw-bold" id="summaryDate"></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5 text-muted small">Total Pembayaran</div>
                            <div class="col-7 fw-bold text-primary" id="summaryTotal"></div>
                        </div>
                        <div class="row">
                            <div class="col-5 text-muted small">Status</div>
                            <div class="col-7 fw-bold text-warning" id="summaryStatus">Menunggu (Pending)</div>
                        </div>
                    </div>

                    <a href="{{ route('dashboard.bookings') }}" class="btn btn-primary w-100 rounded-pill py-2">Lihat Riwayat Pemesanan</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Set min date to today
            const dateInput = document.getElementById('booking_date');
            const today = new Date().toISOString().split('T')[0];
            dateInput.setAttribute('min', today);

            // Participants +/- Logic
            const btnMinus = document.getElementById('btn-minus');
            const btnPlus = document.getElementById('btn-plus');
            const participantsInput = document.getElementById('participants');

            btnMinus.addEventListener('click', () => {
                let val = parseInt(participantsInput.value) || 1;
                if(val > 1) participantsInput.value = val - 1;
                calculatePrice();
            });

            btnPlus.addEventListener('click', () => {
                let val = parseInt(participantsInput.value) || 1;
                if(val < 10) participantsInput.value = val + 1;
                calculatePrice();
            });

            // Restrict manual input
            participantsInput.addEventListener('change', () => {
                let val = parseInt(participantsInput.value);
                if(val < 1 || isNaN(val)) participantsInput.value = 1;
                if(val > 10) participantsInput.value = 10;
                calculatePrice();
            });

            const packageSelect = document.getElementById('trip_package_id');
            const btnCalculate = document.getElementById('btnCalculate');
            
            // Calculate logic
            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
            }

            function calculatePrice() {
                const selectedOption = packageSelect.options[packageSelect.selectedIndex];
                if(selectedOption.value) {
                    const price = parseFloat(selectedOption.getAttribute('data-price'));
                    const participants = parseInt(participantsInput.value);
                    const total = price * participants;

                    document.getElementById('pricePerPerson').innerText = formatRupiah(price);
                    document.getElementById('participantCountDisplay').innerText = participants;
                    document.getElementById('totalPriceDisplay').innerText = formatRupiah(total);
                    
                    document.getElementById('estimationBox').style.display = 'block';
                }
            }

            btnCalculate.addEventListener('click', () => {
                if(!packageSelect.value) {
                    Swal.fire('Oops...', 'Silakan pilih destinasi terlebih dahulu.', 'warning');
                    return;
                }
                calculatePrice();
            });

            // Form Submit via Fetch API
            const form = document.getElementById('bookingForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const submitText = document.getElementById('submitText');
            const submitSpinner = document.getElementById('submitSpinner');
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Basic validation
                if(!packageSelect.value) {
                    packageSelect.classList.add('is-invalid');
                    return;
                } else {
                    packageSelect.classList.remove('is-invalid');
                }

                if(!dateInput.value || dateInput.value < today) {
                    dateInput.classList.add('is-invalid');
                    return;
                } else {
                    dateInput.classList.remove('is-invalid');
                }

                // UI Loading state
                btnSubmit.disabled = true;
                submitText.innerText = 'Memproses...';
                submitSpinner.classList.remove('d-none');

                const formData = new FormData(form);
                
                fetch('{{ route("dashboard.bookings.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if(!response.ok) {
                        return response.json().then(err => { throw err; });
                    }
                    return response.json();
                })
                .then(data => {
                    // Populate Modal
                    const booking = data.booking;
                    document.getElementById('summaryCode').innerText = booking.booking_code;
                    document.getElementById('summaryDestination').innerText = booking.trip_package.package_name;
                    
                    // Format Date
                    const dateObj = new Date(booking.booking_date);
                    document.getElementById('summaryDate').innerText = dateObj.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    
                    document.getElementById('summaryTotal').innerText = formatRupiah(booking.total_price);

                    // Show Modal
                    successModal.show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    let errorMsg = 'Terjadi kesalahan saat memproses pesanan Anda.';
                    if(error.errors) {
                        // Get first validation error
                        errorMsg = Object.values(error.errors)[0][0];
                    }
                    Swal.fire('Gagal!', errorMsg, 'error');
                })
                .finally(() => {
                    // Reset UI Loading
                    btnSubmit.disabled = false;
                    submitText.innerText = 'Pesan Sekarang';
                    submitSpinner.classList.add('d-none');
                });
            });

            // Calculate on select change
            packageSelect.addEventListener('change', () => {
                packageSelect.classList.remove('is-invalid');
                calculatePrice();
            });

            // Check URL parameters if redirected from wishlist
            if(packageSelect.value) {
                calculatePrice();
            }
        });
    </script>
</x-dashboard-layout>
