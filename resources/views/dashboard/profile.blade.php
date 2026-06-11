<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">Profil & Pengaturan Akun</h1>
            <p class="text-muted">Kelola informasi pribadi dan preferensi akun Anda.</p>
        </div>
    </div>

    <div class="row">
        <!-- Profile Form -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-person-lines-fill me-2"></i> Informasi Pribadi
                    </h5>
                </div>
                <div class="card-body pt-0">
                    <form class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" class="form-control" id="fullName" placeholder="Nama Lengkap" value="{{ auth()->user()->name ?? 'User' }}" required>
                                    <label for="fullName">Nama Lengkap <span class="text-danger">*</span></label>
                                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" id="emailAddress" placeholder="Email" value="{{ auth()->user()->email ?? 'user@example.com' }}" required>
                                    <label for="emailAddress">Alamat Email <span class="text-danger">*</span></label>
                                    <div class="invalid-feedback">Format email tidak valid.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="tel" class="form-control" id="phoneNumber" placeholder="Nomor Telepon">
                                    <label for="phoneNumber">Nomor Telepon (Opsional)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="date" class="form-control" id="birthDate" placeholder="Tanggal Lahir">
                                    <label for="birthDate">Tanggal Lahir (Opsional)</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" placeholder="Alamat Lengkap" id="address" style="height: 100px"></textarea>
                                    <label for="address">Alamat Lengkap</label>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">Ubah Password</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="currentPassword" placeholder="Password Saat Ini">
                                    <label for="currentPassword">Password Saat Ini</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="password" class="form-control" id="newPassword" placeholder="Password Baru">
                                    <label for="newPassword">Password Baru</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Widgets -->
        <div class="col-lg-4">
            <!-- Profile Picture -->
            <div class="card shadow-sm border-0 rounded-4 mb-4 text-center">
                <div class="card-body p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <button class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 shadow" style="width: 35px; height: 35px;" title="Ubah Foto">
                            <i class="bi bi-camera"></i>
                        </button>
                    </div>
                    <h5 class="fw-bold mb-1">{{ auth()->user()->name ?? 'Pengguna' }}</h5>
                    <p class="text-muted small mb-3">{{ auth()->user()->email ?? '' }}</p>
                    <span class="badge bg-success rounded-pill px-3 py-2">Akun Aktif</span>
                </div>
            </div>

            <!-- Account Stats -->
            @if(!auth()->user()->isAdmin())
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h6 class="mb-0 fw-bold text-primary">
                        <i class="bi bi-bar-chart-line me-2"></i> Statistik Aktivitas
                    </h6>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                            <span class="text-muted"><i class="bi bi-ticket-perforated me-2"></i> Total Pesanan</span>
                            <span class="badge bg-primary rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                            <span class="text-muted"><i class="bi bi-heart me-2"></i> Item Wishlist</span>
                            <span class="badge bg-danger rounded-pill">0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <span class="text-muted"><i class="bi bi-star me-2"></i> Ulasan Diberikan</span>
                            <span class="badge bg-warning text-dark rounded-pill">0</span>
                        </li>
                    </ul>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Client-side Validation Script -->
    <script>
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        } else {
                            event.preventDefault() // Prevent actual submit for demo purposes
                            // Di aplikasi nyata, hapus event.preventDefault() di sini atau gunakan AJAX fetch()
                            Swal.fire('Berhasil!', 'Profil Anda telah diperbarui.', 'success');
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
</x-dashboard-layout>
