<x-dashboard-layout>
    <!-- Welcome Section -->
    <div class="welcome-section mb-5">
        <div>
            <h1 class="mb-2">Pengaturan Akun</h1>
            <p class="mb-0">Kelola preferensi, keamanan, dan notifikasi akun Anda</p>
        </div>
    </div>

    <div class="row">
        <!-- Settings Menu -->
        <div class="col-lg-3 mb-4">
            <div class="dashboard-card">
                <div class="card-body p-0">
                    <div class="nav flex-column nav-pills" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start" id="general-tab" data-bs-toggle="pill" data-bs-target="#general" type="button" role="tab">
                            <i class="bi bi-gear me-2"></i> Umum
                        </button>
                        <button class="nav-link text-start" id="security-tab" data-bs-toggle="pill" data-bs-target="#security" type="button" role="tab">
                            <i class="bi bi-shield-lock me-2"></i> Keamanan
                        </button>
                        <button class="nav-link text-start" id="notifications-tab" data-bs-toggle="pill" data-bs-target="#notifications" type="button" role="tab">
                            <i class="bi bi-bell me-2"></i> Notifikasi
                        </button>
                        <button class="nav-link text-start" id="privacy-tab" data-bs-toggle="pill" data-bs-target="#privacy" type="button" role="tab">
                            <i class="bi bi-lock me-2"></i> Privasi
                        </button>
                        <button class="nav-link text-start" id="billing-tab" data-bs-toggle="pill" data-bs-target="#billing" type="button" role="tab">
                            <i class="bi bi-credit-card me-2"></i> Pembayaran
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Content -->
        <div class="col-lg-9">
            <div class="tab-content">
                <!-- General Settings -->
                <div class="tab-pane fade show active" id="general" role="tabpanel">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h5 class="mb-0">Pengaturan Umum</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Bahasa</label>
                                <select class="form-select">
                                    <option selected>Bahasa Indonesia</option>
                                    <option>English</option>
                                    <option>日本語</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Zona Waktu</label>
                                <select class="form-select">
                                    <option selected>(UTC+7:00) Bangkok, Hanoi, Jakarta</option>
                                    <option>(UTC+6:00) Yangon</option>
                                    <option>(UTC+8:00) Hong Kong, Singapore</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Format Tanggal</label>
                                <select class="form-select">
                                    <option selected>DD/MM/YYYY</option>
                                    <option>MM/DD/YYYY</option>
                                    <option>YYYY-MM-DD</option>
                                </select>
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="darkMode" checked>
                                <label class="form-check-label" for="darkMode">Mode Gelap (Belum Tersedia)</label>
                            </div>

                            <button class="btn btn-modern primary">
                                <i class="bi bi-check me-2"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                <div class="tab-pane fade" id="security" role="tabpanel">
                    <div class="dashboard-card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Ubah Password</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Password Lama</label>
                                <input type="password" class="form-control" placeholder="Masukkan password lama">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Password Baru</label>
                                <input type="password" class="form-control" placeholder="Masukkan password baru">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold mb-2">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" placeholder="Konfirmasi password baru">
                            </div>

                            <button class="btn btn-modern primary">
                                <i class="bi bi-check me-2"></i> Ubah Password
                            </button>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <h5 class="mb-0">Verifikasi Dua Faktor</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3">Tingkatkan keamanan akun Anda dengan mengaktifkan verifikasi dua faktor</p>
                            <button class="btn btn-modern primary">
                                <i class="bi bi-shield-check me-2"></i> Aktifkan 2FA
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div class="tab-pane fade" id="notifications" role="tabpanel">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h5 class="mb-0">Preferensi Notifikasi</h5>
                        </div>
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Email</h6>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="bookingNotif" checked>
                                <label class="form-check-label" for="bookingNotif">
                                    Notifikasi Pemesanan
                                    <small class="d-block text-muted">Dapatkan update tentang status pemesanan Anda</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="reviewNotif" checked>
                                <label class="form-check-label" for="reviewNotif">
                                    Reminder Ulasan
                                    <small class="d-block text-muted">Pengingat untuk meninggalkan ulasan setelah perjalanan</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="promoNotif" checked>
                                <label class="form-check-label" for="promoNotif">
                                    Penawaran & Promosi
                                    <small class="d-block text-muted">Dapatkan informasi tentang penawaran eksklusif</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="newsNotif">
                                <label class="form-check-label" for="newsNotif">
                                    Newsletter
                                    <small class="d-block text-muted">Tips dan berita terbaru tentang traveling</small>
                                </label>
                            </div>

                            <button class="btn btn-modern primary">
                                <i class="bi bi-check me-2"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Privacy Settings -->
                <div class="tab-pane fade" id="privacy" role="tabpanel">
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h5 class="mb-0">Pengaturan Privasi</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="publicProfile" checked>
                                <label class="form-check-label" for="publicProfile">
                                    Profil Publik
                                    <small class="d-block text-muted">Izinkan orang lain melihat profil dan ulasan Anda</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="showEmail">
                                <label class="form-check-label" for="showEmail">
                                    Tampilkan Email
                                    <small class="d-block text-muted">Tampilkan email di profil publik Anda</small>
                                </label>
                            </div>

                            <div class="form-check form-switch mb-4">
                                <input class="form-check-input" type="checkbox" id="allowMessage" checked>
                                <label class="form-check-label" for="allowMessage">
                                    Izinkan Pesan dari Pengguna Lain
                                    <small class="d-block text-muted">Terima pesan dari pengguna WanderLust lainnya</small>
                                </label>
                            </div>

                            <button class="btn btn-modern primary">
                                <i class="bi bi-check me-2"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Billing Settings -->
                <div class="tab-pane fade" id="billing" role="tabpanel">
                    <div class="dashboard-card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex align-items-center p-3 border rounded" style="background-color: var(--gray-50);">
                                    <i class="bi bi-credit-card" style="font-size: 2rem; color: var(--primary-color); margin-right: 1rem;"></i>
                                    <div class="flex-grow-1">
                                        <strong>Kartu Kredit</strong>
                                        <p class="text-muted small mb-0">**** **** **** 4242</p>
                                    </div>
                                    <button class="btn btn-sm btn-modern secondary">Ubah</button>
                                </div>
                            </div>

                            <a href="#" class="btn btn-modern primary w-100">
                                <i class="bi bi-plus me-2"></i> Tambah Metode Pembayaran
                            </a>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="card-header">
                            <h5 class="mb-0">Riwayat Pembayaran</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-modern mb-0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Deskripsi</th>
                                            <th>Jumlah</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>15 Jun 2026</td>
                                            <td>Pemesanan Bali - Pantai Kuta</td>
                                            <td>Rp 1.500.000</td>
                                            <td><span class="badge badge-status badge-completed">Lunas</span></td>
                                        </tr>
                                        <tr>
                                            <td>20 Jun 2026</td>
                                            <td>Pemesanan Yogyakarta - Borobudur</td>
                                            <td>Rp 2.000.000</td>
                                            <td><span class="badge badge-status badge-pending">Tertunda</span></td>
                                        </tr>
                                        <tr>
                                            <td>10 Jun 2026</td>
                                            <td>Pemesanan Jakarta - City Tour</td>
                                            <td>Rp 500.000</td>
                                            <td><span class="badge badge-status badge-completed">Lunas</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
