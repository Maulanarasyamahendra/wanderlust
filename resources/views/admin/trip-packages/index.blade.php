<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800"><i class="bi bi-box-seam text-primary me-2"></i> Manajemen Paket Perjalanan</h1>
            <p class="text-muted">Kelola seluruh paket trip, harga, dan ketersediaan kuota.</p>
            <a href="{{ route('admin.trip-packages.create') }}" class="btn btn-primary rounded-pill shadow-sm px-4">
            <i class="bi bi-plus-circle me-2"></i> Tambah Paket
        </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Nama Paket</th>
                            <th class="py-3">Destinasi</th>
                            <th class="py-3">Harga</th>
                            <th class="py-3">Durasi</th>
                            <th class="py-3">Tersedia Tgl</th>
                            <th class="py-3">Status</th>
                            <th class="pe-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($packages as $package)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $package->package_name }}</td>
                            <td>{{ optional($package->destination)->name ?? '-' }}</td>
                            <td class="text-success fw-bold">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                            <td>{{ $package->duration_days }} Hari</td>
                            <td>
                                {{ \Carbon\Carbon::parse($package->available_date)->format('d M Y') }}
                                <br><small class="text-muted">s/d {{ \Carbon\Carbon::parse($package->end_date)->format('d M Y') }}</small>
                            </td>
                            <td>
                                @if($package->status == 'available')
                                    <span class="badge bg-success rounded-pill px-3 py-2">Tersedia</span>
                                @elseif($package->status == 'full')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Penuh</span>
                                @else
                                    <span class="badge bg-danger rounded-pill px-3 py-2">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="pe-4 text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.trip-packages.edit', $package->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.trip-packages.destroy', $package->id) }}" method="POST" class="d-inline form-delete">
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
                                    <h5 class="text-muted">Belum ada paket perjalanan.</h5>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($packages->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $packages->links() }}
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
                        title: 'Hapus Paket?',
                        text: "Data paket perjalanan tidak dapat dipulihkan!",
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
