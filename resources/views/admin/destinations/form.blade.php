<x-dashboard-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="bi {{ isset($destination) ? 'bi-pencil-square' : 'bi-plus-circle' }} text-primary me-2"></i> 
                {{ isset($destination) ? 'Edit Destinasi' : 'Tambah Destinasi Baru' }}
            </h1>
            <p class="text-muted">Isi formulir di bawah ini dengan detail destinasi wisata.</p>
        </div>
        <a href="{{ route('admin.destinations.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <form action="{{ isset($destination) ? route('admin.destinations.update', $destination->id) : route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        @csrf
                        @if(isset($destination))
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Nama Destinasi" value="{{ old('name', $destination->name ?? '') }}" required>
                                    <label for="name">Nama Destinasi <span class="text-danger">*</span></label>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" id="location" placeholder="Lokasi/Kota" value="{{ old('location', $destination->location ?? '') }}" required>
                                    <label for="location">Lokasi / Kota <span class="text-danger">*</span></label>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <input type="text" name="price_range" class="form-control @error('price_range') is-invalid @enderror" id="price_range" placeholder="Rentang Harga" value="{{ old('price_range', $destination->price_range ?? '') }}">
                                    <label for="price_range">Rentang Harga (Opsional)</label>
                                    <div class="form-text">Contoh: Rp 500.000 - Rp 2.000.000</div>
                                    @error('price_range')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating mb-3">
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" id="status" required>
                                        <option value="active" {{ old('status', $destination->status ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ old('status', $destination->status ?? '') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                    <label for="status">Status Destinasi <span class="text-danger">*</span></label>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" placeholder="Deskripsi Destinasi" style="height: 120px" required>{{ old('description', $destination->description ?? '') }}</textarea>
                                    <label for="description">Deskripsi Destinasi <span class="text-danger">*</span></label>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-floating mb-3">
                                    <textarea name="facilities" class="form-control @error('facilities') is-invalid @enderror" id="facilities" placeholder="Fasilitas (Pisahkan dengan koma)" style="height: 100px">{{ old('facilities', $destination->facilities ?? '') }}</textarea>
                                    <label for="facilities">Fasilitas yang ada (Pisahkan dengan koma)</label>
                                    @error('facilities')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="image" class="form-label fw-bold">Foto Destinasi</label>
                                @if(isset($destination) && $destination->image)
                                    <div class="mb-3">
                                        <img src="{{ Storage::url($destination->image) }}" alt="Foto {{ $destination->name }}" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image" accept="image/*">
                                <div class="form-text">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 border-top pt-3">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i> Simpan Destinasi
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
