<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Wishlist (Favorit)</h1>
            <p class="text-muted">Daftar destinasi impian Anda yang disimpan untuk nanti.</p>
        </div>
        <a href="{{ route('trips.index') }}" class="btn btn-primary d-none d-md-inline-block">
            <i class="bi bi-compass me-2"></i> Jelajahi Lagi
        </a>
    </div>

    <!-- Toast Container for Notifications -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
        <div id="wishlistToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    Item berhasil dihapus dari Wishlist.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    @if($wishlists->count() > 0)
        <div class="row" id="wishlistContainer">
            @foreach($wishlists as $wishlist)
                @php
                    $package = $wishlist->tripPackage;
                    $destination = $package ? $package->destination : null;
                @endphp
                @if($package && $destination)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4 wishlist-item" id="wishlist-card-{{ $wishlist->id }}">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative">
                        <!-- Delete Button (Absolute) -->
                        <button class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle shadow btn-delete-wishlist"
                                data-id="{{ $wishlist->id }}"
                                title="Hapus dari Wishlist"
                                style="width: 32px; height: 32px; z-index: 10;">
                            <i class="bi bi-x-lg"></i>
                        </button>

                        <img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?w=400&h=250&fit=crop" class="card-img-top" alt="{{ $package->name }}">

                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2 align-self-start">{{ $destination->name }}</span>
                            <h5 class="card-title fw-bold text-dark mb-1">{{ $package->name }}</h5>
                            <p class="text-muted small mb-3"><i class="bi bi-clock me-1"></i> {{ $package->duration }} Hari</p>

                            <div class="mt-auto">
                                <p class="text-primary fw-bold fs-5 mb-3">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                                <a href="{{ route('dashboard.bookings.create', ['package' => $package->id]) }}" class="btn btn-outline-primary w-100 rounded-pill">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    @else

        <div class="text-center py-5 bg-white rounded-4 shadow-sm" id="emptyStateContainer">
            <img src="{{ asset('assets/image/empty-wishlist.svg') }}" alt="Empty Wishlist" class="img-fluid mb-4" style="max-width: 250px; opacity: 0.8;">
            <h4 class="fw-bold text-dark">Wishlist Anda Masih Kosong</h4>
            <p class="text-muted mb-4">Anda belum menyimpan destinasi apapun. Yuk cari destinasi impianmu sekarang!</p>
            <a href="{{ route('trips.index') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-search me-2"></i> Mulai Jelajahi
            </a>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.btn-delete-wishlist');
            const toastEl = document.getElementById('wishlistToast');
            const toast = new bootstrap.Toast(toastEl);

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const card = document.getElementById('wishlist-card-' + id);

                    Swal.fire({
                        title: 'Hapus dari Wishlist?',
                        text: "Item ini akan dihapus dari daftar favorit Anda.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {

                            fetch(`/dashboard/wishlist/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json'
                                }
                            })
                            .then(response => {
                                if(!response.ok) throw new Error('Network error');
                                return response.json();
                            })
                            .then(data => {

                                card.style.transition = "opacity 0.5s ease, transform 0.5s ease";
                                card.style.opacity = "0";
                                card.style.transform = "scale(0.9)";

                                setTimeout(() => {
                                    card.remove();


                                    const container = document.getElementById('wishlistContainer');
                                    if(container && container.querySelectorAll('.wishlist-item').length === 0) {
                                        location.reload(); // Reload to show empty state blade properly
                                    }
                                }, 500);

                               
                                document.getElementById('toastMessage').innerText = data.message;
                                toast.show();
                            })
                            .catch(error => {
                                Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                            });
                        }
                    });
                });
            });
        });
    </script>
</x-dashboard-layout>
