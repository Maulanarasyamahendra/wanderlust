<x-dashboard-layout>
    <!-- Welcome Section -->
    <div class="welcome-section mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-2">Ulasan Saya</h1>
                <p class="mb-0">Bagikan pengalaman perjalanan Anda dan bantu traveler lain</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createReviewModal">
                    <i class="bi bi-pencil-square me-2"></i> Tulis Ulasan
                </button>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Reviews List -->
    <div class="row">
        @forelse($reviews as $review)
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="row align-items-start">
                        @if($review->photo)
                        <div class="col-md-3">
                            <img src="{{ Storage::url($review->photo) }}" alt="Review Photo" class="img-fluid rounded-3 mb-3 mb-md-0" style="height: 150px; object-fit: cover; width: 100%;">
                        </div>
                        @endif
                        <div class="col-md-{{ $review->photo ? '9' : '12' }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $review->title }}</h5>
                                    <h6 class="text-primary mb-1">{{ optional($review->tripPackage)->name }}</h6>
                                    <small class="text-muted">Diulas pada {{ \Carbon\Carbon::parse($review->created_at)->format('d F Y') }}</small>
                                </div>
                                <div class="text-end">
                                    <div class="mb-2 text-warning fs-5">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                        <span class="ms-2 fw-bold text-dark">{{ number_format($review->rating, 1) }}</span>
                                    </div>
                                </div>
                            </div>

                            <p class="mb-3 text-secondary">{{ $review->review_text }}</p>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editReviewModal{{ $review->id }}">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <form action="{{ route('dashboard.reviews.destroy', $review) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal for {{ $review->id }} -->
        <div class="modal fade" id="editReviewModal{{ $review->id }}" tabindex="-1" aria-labelledby="editReviewModalLabel{{ $review->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('dashboard.reviews.update', $review) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-light border-0">
                            <h5 class="modal-title fw-bold" id="editReviewModalLabel{{ $review->id }}">Edit Ulasan</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="title{{ $review->id }}" name="title" placeholder="Judul Ulasan" value="{{ $review->title }}" required>
                                <label for="title{{ $review->id }}">Judul Ulasan</label>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Rating</label>
                                <select class="form-select" name="rating" required>
                                    @for($i=5; $i>=1; $i--)
                                        <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="form-floating mb-3">
                                <textarea class="form-control" placeholder="Tulis pengalaman Anda di sini" id="review_text{{ $review->id }}" name="review_text" style="height: 150px" required>{{ $review->review_text }}</textarea>
                                <label for="review_text{{ $review->id }}">Isi Ulasan</label>
                            </div>

                            <div class="mb-3">
                                <label for="photo{{ $review->id }}" class="form-label fw-bold">Upload Foto Baru (Opsional)</label>
                                <input class="form-control" type="file" id="photo{{ $review->id }}" name="photo" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer border-0 bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-chat-square-text text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 fw-bold text-dark">Belum Ada Ulasan</h4>
                <p class="text-muted">Anda belum pernah menulis ulasan. Bagikan pengalaman Anda sekarang!</p>
                <button class="btn btn-primary mt-2 px-4" data-bs-toggle="modal" data-bs-target="#createReviewModal">Mulai Tulis Ulasan</button>
            </div>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $reviews->links() }}
    </div>

    <!-- Create Review Modal -->
    <div class="modal fade" id="createReviewModal" tabindex="-1" aria-labelledby="createReviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('dashboard.reviews.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-light border-0">
                        <h5 class="modal-title fw-bold" id="createReviewModalLabel">Tulis Ulasan Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Paket Perjalanan yang Diulas</label>
                            <select class="form-select" name="booking_id" id="bookingSelect" required>
                                <option value="" selected disabled>-- Pilih Perjalanan (Selesai) --</option>
                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}" data-trip="{{ $booking->trip_package_id }}">
                                        {{ optional($booking->tripPackage)->name }} (Tanggal: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="hidden" name="trip_package_id" id="tripPackageId">
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="title" name="title" placeholder="Judul Ulasan" required>
                            <label for="title">Judul Ulasan (Contoh: Pengalaman Luar Biasa!)</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Rating</label>
                            <select class="form-select" name="rating" required>
                                <option value="5">5 Bintang - Sangat Baik</option>
                                <option value="4">4 Bintang - Baik</option>
                                <option value="3">3 Bintang - Cukup</option>
                                <option value="2">2 Bintang - Buruk</option>
                                <option value="1">1 Bintang - Sangat Buruk</option>
                            </select>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" placeholder="Tulis pengalaman Anda di sini" id="review_text" name="review_text" style="height: 150px" required></textarea>
                            <label for="review_text">Ceritakan Pengalaman Anda</label>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label fw-bold">Upload Foto (Opsional)</label>
                            <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts for UI interactions -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto fill trip_package_id when booking is selected
            const bookingSelect = document.getElementById('bookingSelect');
            const tripPackageIdInput = document.getElementById('tripPackageId');

            if(bookingSelect) {
                bookingSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    tripPackageIdInput.value = selectedOption.getAttribute('data-trip');
                });
            }

            // SweetAlert for Delete Confirmation
            const deleteBtns = document.querySelectorAll('.delete-btn');
            deleteBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('.delete-form');
                    Swal.fire({
                        title: 'Hapus Ulasan?',
                        text: "Data yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // SweetAlert for Success
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session("success") }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif
        });
    </script>
</x-dashboard-layout>
