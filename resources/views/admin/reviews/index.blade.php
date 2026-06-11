<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800"><i class="bi bi-star-half text-primary me-2"></i> Moderasi Ulasan</h1>
            <p class="text-muted">Pantau ulasan dari pelanggan dan hapus ulasan yang melanggar ketentuan.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Pelanggan</th>
                            <th class="py-3">Paket Trip</th>
                            <th class="py-3">Rating</th>
                            <th class="py-3">Ulasan</th>
                            <th class="py-3">Tanggal</th>
                            <th class="pe-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ optional($review->user)->name ?? 'User Terhapus' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ optional($review->tripPackage)->package_name ?? 'Paket Terhapus' }}</span>
                            </td>
                            <td>
                                <div class="text-warning">
                                    @for($i=1; $i<=5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="bi bi-star-fill"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </td>
                            <td style="max-width: 300px;">
                                <p class="mb-0 text-truncate" title="{{ $review->review_text }}">{{ $review->review_text }}</p>
                            </td>
                            <td class="text-muted small">
                                {{ $review->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="pe-4 text-center">
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus Ulasan">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="text-center py-5">
                                    <h5 class="text-muted">Belum ada ulasan dari pelanggan.</h5>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($reviews->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $reviews->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- SweetAlert2 Delete Confirmation -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('.form-delete');
                    Swal.fire({
                        title: 'Hapus Ulasan?',
                        text: "Ulasan ini akan dihapus secara permanen dari sistem!",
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
        });
    </script>
</x-dashboard-layout>
