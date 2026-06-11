<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="bi {{ isset($tripPackage) ? 'bi-pencil-square' : 'bi-plus-circle' }} text-primary me-2"></i> 
                {{ isset($tripPackage) ? 'Edit Paket Perjalanan' : 'Tambah Paket Perjalanan Baru' }}
            </h1>
            <p class="text-muted">Isi formulir di bawah ini dengan detail paket wisata.</p>
        </div>
        <a href="{{ route('admin.trip-packages.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <form action="{{ isset($tripPackage) ? route('admin.trip-packages.update', $tripPackage->id) : route('admin.trip-packages.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        @if(isset($tripPackage))
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="package_name" class="form-control @error('package_name') is-invalid @enderror" id="package_name" placeholder="Nama Paket" value="{{ old('package_name', $tripPackage->package_name ?? '') }}" required>
                                    <label for="package_name">Nama Paket Perjalanan <span class="text-danger">*</span></label>
                                    @error('package_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="destination_id" class="form-select @error('destination_id') is-invalid @enderror" id="destination_id" required>
                                        <option value="">Pilih Destinasi</option>
                                        @foreach($destinations as $destination)
                                            <option value="{{ $destination->id }}" {{ (old('destination_id', $tripPackage->destination_id ?? '')) == $destination->id ? 'selected' : '' }}>
                                                {{ $destination->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="destination_id">Destinasi Terkait <span class="text-danger">*</span></label>
                                    @error('destination_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="Harga" value="{{ old('price', $tripPackage->price ?? '') }}" min="0" required>
                                    <label for="price">Harga per Orang (Rp) <span class="text-danger">*</span></label>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="number" name="duration_days" class="form-control @error('duration_days') is-invalid @enderror" id="duration_days" placeholder="Durasi" value="{{ old('duration_days', $tripPackage->duration_days ?? '') }}" min="1" required>
                                    <label for="duration_days">Durasi (Hari) <span class="text-danger">*</span></label>
                                    @error('duration_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="number" name="max_participants" class="form-control @error('max_participants') is-invalid @enderror" id="max_participants" placeholder="Kuota" value="{{ old('max_participants', $tripPackage->max_participants ?? '') }}" min="1" required>
                                    <label for="max_participants">Batas Peserta <span class="text-danger">*</span></label>
                                    @error('max_participants')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="date" name="available_date" class="form-control @error('available_date') is-invalid @enderror" id="available_date" value="{{ old('available_date', isset($tripPackage) ? \Carbon\Carbon::parse($tripPackage->available_date)->format('Y-m-d') : '') }}" required>
                                    <label for="available_date">Tersedia Mulai Tanggal <span class="text-danger">*</span></label>
                                    @error('available_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" value="{{ old('end_date', isset($tripPackage) ? \Carbon\Carbon::parse($tripPackage->end_date)->format('Y-m-d') : '') }}" required>
                                    <label for="end_date">Tersedia Sampai Tanggal <span class="text-danger">*</span></label>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" id="status" required>
                                        <option value="available" {{ old('status', $tripPackage->status ?? '') == 'available' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="full" {{ old('status', $tripPackage->status ?? '') == 'full' ? 'selected' : '' }}>Penuh</option>
                                        <option value="cancelled" {{ old('status', $tripPackage->status ?? '') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <label for="status">Status Penjualan <span class="text-danger">*</span></label>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" placeholder="Deskripsi Paket" style="height: 100px" required>{{ old('description', $tripPackage->description ?? '') }}</textarea>
                                    <label for="description">Deskripsi Paket <span class="text-danger">*</span></label>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea name="includes" class="form-control @error('includes') is-invalid @enderror" id="includes" placeholder="Fasilitas Termasuk" style="height: 100px">{{ old('includes', $tripPackage->includes ?? '') }}</textarea>
                                    <label for="includes">Fasilitas Termasuk (Opsional)</label>
                                    <div class="form-text text-muted">Contoh: Tiket pesawat, Hotel bintang 4, Makan 3x sehari.</div>
                                    @error('includes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i> Simpan Paket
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
