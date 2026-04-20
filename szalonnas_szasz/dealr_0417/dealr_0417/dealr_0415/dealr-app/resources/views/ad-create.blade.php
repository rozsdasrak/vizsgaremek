{{-- resources/views/ad-create.blade.php --}}

@extends('layout')

@section('title', 'Új hirdetés feladása - Dealr')

@section('content')
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="mb-4">
                    <a href="{{ route('profile') }}" class="btn btn-outline-secondary mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2"
                            viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                        </svg>
                        Vissza a profilhoz
                    </a>
                    <h2 class="fw-bold text-gradient">Új hirdetés feladása</h2>
                    <p class="text-muted">Töltsd ki az alábbi mezőket és add fel hirdetésedet! 🚀</p>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('ad.store') }}" method="POST" enctype="multipart/form-data" id="adForm">
                            @csrf

                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Hirdetés címe *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title') }}"
                                    placeholder="pl. iPhone 13 Pro 128GB Kék" maxlength="100" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">5-100 karakter</small>
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label for="category_id" class="form-label fw-semibold">Kategória *</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                                    name="category_id" required>
                                    <option value="">Válassz kategóriát...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}"
                                            {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold">Leírás *</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="8" placeholder="Írd le részletesen a termék jellemzőit, állapotát, esetleges hibáit..." maxlength="5000"
                                    required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Legalább 20 karakter, maximum 5000 karakter</small>
                            </div>

                            <!-- Price & City Row -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="price" class="form-label fw-semibold">Ár (Ft) *</label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror"
                                        id="price" name="price" value="{{ old('price') }}" placeholder="50000"
                                        min="0" step="1" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label fw-semibold">Város *</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        id="city" name="city" value="{{ old('city', Auth::user()->city) }}"
                                        placeholder="Budapest" maxlength="50" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Images -->
                            <div class="mb-4">
                                <label for="images" class="form-label fw-semibold">Képek feltöltése *</label>
                                <input type="file"
                                    class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
                                    id="images" name="images[]" accept="image/jpeg,image/jpg,image/png,image/webp"
                                    multiple>
                                @error('images')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('images.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted d-block mb-2">
                                    Kattints ide és válassz képeket (többször is hozzáadhatsz), max 5MB/kép, összesen max 5
                                    kép.
                                    <br>Támogatott formátumok: JPG, PNG, WEBP
                                </small>
                                <span id="imageCount" class="badge bg-primary">Kiválasztott képek: 0 / 5</span>

                                <!-- Image Preview -->
                                <div id="imagePreview" class="row g-2 mt-3"></div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path
                                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                                    </svg>
                                    Hirdetés feladása
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Card -->
                <div class="card border-0 shadow-sm mt-4 dealr-gradient-bg">
                    <div class="card-body text-white">
                        <h6 class="fw-bold mb-3">💡 Tippek sikeres hirdetéshez:</h6>
                        <ul class="mb-0">
                            <li>Több képet is hozzáadhatsz egyesével vagy csoportosan</li>
                            <li>Az első kép lesz a főkép</li>
                            <li>Használj tiszta, jó minőségű képeket</li>
                            <li>Írd le részletesen a termék állapotát</li>
                            <li>Adj meg valós árat</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Globális fájl tároló
        let selectedFiles = [];
        let dataTransfer = new DataTransfer();

        // Image selection handler
        document.getElementById('images').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const imageCount = document.getElementById('imageCount');

            const newFiles = Array.from(e.target.files);

            // Add new files
            newFiles.forEach(file => {
                // Check if already exists
                const exists = selectedFiles.some(f =>
                    f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                );

                if (!exists && selectedFiles.length < 5) {
                    // Validate size
                    if (file.size > 5 * 1024 * 1024) {
                        alert(`A(z) "${file.name}" fájl túl nagy! Maximum 5MB lehet.`);
                        return;
                    }

                    // Validate type
                    if (!['image/jpeg', 'image/jpg', 'image/png', 'image/webp'].includes(file.type)) {
                        alert(`A(z) "${file.name}" nem támogatott formátum!`);
                        return;
                    }

                    selectedFiles.push(file);
                    dataTransfer.items.add(file);
                }
            });

            // Check limit
            if (selectedFiles.length > 5) {
                alert('Maximum 5 képet tölthetsz fel!');
                selectedFiles = selectedFiles.slice(0, 5);

                dataTransfer = new DataTransfer();
                selectedFiles.forEach(f => dataTransfer.items.add(f));
            }

            // Update input
            this.files = dataTransfer.files;

            // Update counter
            imageCount.textContent = `Kiválasztott képek: ${selectedFiles.length} / 5`;
            imageCount.className = selectedFiles.length >= 5 ? 'badge bg-success' : 'badge bg-primary';

            // Render preview
            renderPreview();
        });

        function renderPreview() {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4';
                    col.innerHTML = `
                <div class="card border-0 shadow-sm position-relative">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle preview-remove-btn" onclick="removeImage(${index})">
                        ✕
                    </button>
                    <img src="${event.target.result}" class="card-img-top preview-thumb">
                    <div class="card-body p-2 text-center">
                        <small class="text-muted fw-bold">${index === 0 ? '🌟 Főkép' : 'Kép ' + (index + 1)}</small>
                        <br>
                        <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                    </div>
                </div>
            `;
                    preview.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeImage(index) {
            selectedFiles.splice(index, 1);

            // Rebuild DataTransfer
            dataTransfer = new DataTransfer();
            selectedFiles.forEach(f => dataTransfer.items.add(f));

            // Update input
            document.getElementById('images').files = dataTransfer.files;

            // Update counter
            const imageCount = document.getElementById('imageCount');
            imageCount.textContent = `Kiválasztott képek: ${selectedFiles.length} / 5`;
            imageCount.className = selectedFiles.length >= 5 ? 'badge bg-success' : 'badge bg-primary';

            // Re-render
            renderPreview();
        }

        // Form submit
        document.getElementById('adForm').addEventListener('submit', function(e) {
            if (selectedFiles.length === 0) {
                e.preventDefault();
                alert('Legalább 1 képet fel kell töltened!');
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
        Feltöltés folyamatban... (${selectedFiles.length} kép)
    `;
        });
    </script>
@endsection
