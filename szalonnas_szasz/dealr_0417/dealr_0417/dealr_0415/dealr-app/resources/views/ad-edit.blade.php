{{-- resources/views/ad-edit.blade.php --}}

@extends('layout')

@section('title', 'Hirdetés szerkesztése - Dealr')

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
                    <h2 class="fw-bold text-gradient">Hirdetés szerkesztése</h2>
                    <p class="text-muted">Módosítsd a hirdetés adatait vagy adj hozzá új képeket! ✏️</p>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('ad.update', $ad->ad_id) }}" method="POST" enctype="multipart/form-data"
                            id="adForm">
                            @csrf

                            <!-- Title -->
                            <div class="mb-4">
                                <label for="title" class="form-label fw-semibold">Hirdetés címe *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $ad->title) }}"
                                    placeholder="pl. iPhone 13 Pro 128GB Kék" maxlength="100" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label for="category_id" class="form-label fw-semibold">Kategória *</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                                    name="category_id" required>
                                    <option value="">Válassz kategóriát...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}"
                                            {{ old('category_id', $ad->category_id) == $category->category_id ? 'selected' : '' }}>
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
                                    rows="8" placeholder="Írd le részletesen a termék jellemzőit..." maxlength="5000" required>{{ old('description', $ad->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price & City Row -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="price" class="form-label fw-semibold">Ár (Ft) *</label>
                                    <input type="number" class="form-control @error('price') is-invalid @enderror"
                                        id="price" name="price" value="{{ old('price', $ad->price) }}" min="0"
                                        step="1" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label fw-semibold">Város *</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        id="city" name="city" value="{{ old('city', $ad->city) }}" maxlength="50"
                                        required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Existing Images -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Jelenlegi képek ({{ $ad->images->count() }} / 5)</label>
                                <div class="row g-2">
                                    @foreach ($ad->images as $image)
                                        <div class="col-6 col-md-4">
                                            <div class="card border-0 shadow-sm position-relative">
                                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                                    class="card-img-top preview-thumb">
                                                <div class="card-body p-2 text-center">
                                                    <small class="text-muted fw-bold">{{ $image->is_main ? '🌟 Főkép' : 'Kép' }}</small>
                                                    <br>
                                                    @if ($ad->images->count() > 1)
                                                        <button type="button" class="btn btn-danger btn-sm mt-1"
                                                            onclick="deleteImage('{{ route('ad.image.delete', [$ad->ad_id, $image->image_id]) }}')">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="12"
                                                                height="12" fill="currentColor" viewBox="0 0 16 16">
                                                                <path
                                                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z" />
                                                                <path
                                                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1ZM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118ZM2.5 3h11V2h-11v1Z" />
                                                            </svg>
                                                            Törlés
                                                        </button>
                                                    @else
                                                        <small class="text-muted d-block mt-1">Utolsó kép</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Add New Images -->
                            @if ($ad->images->count() < 5)
                                <div class="mb-4">
                                    <label for="images" class="form-label fw-semibold">Új képek hozzáadása (opcionális)</label>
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
                                        Jelenleg {{ $ad->images->count() }} kép van, még {{ 5 - $ad->images->count() }}
                                        képet adhatsz hozzá.
                                    </small>
                                    <span id="imageCount" class="badge bg-primary">Új képek: 0</span>

                                    <!-- New Images Preview -->
                                    <div id="imagePreview" class="row g-2 mt-3"></div>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <strong>Maximum képszám elérve!</strong> Már 5 kép van feltöltve. Törölj egyet ha újat
                                    szeretnél hozzáadni.
                                </div>
                            @endif

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path
                                            d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                    </svg>
                                    Változtatások mentése
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        let selectedFiles = [];
        let dataTransfer = new DataTransfer();
        const maxAllowed = {{ 5 - $ad->images->count() }};
        const csrfToken = '{{ csrf_token() }}';

        document.getElementById('images')?.addEventListener('change', function(e) {
            const imageCount = document.getElementById('imageCount');
            const newFiles = Array.from(e.target.files);

            newFiles.forEach(file => {
                const exists = selectedFiles.some(f =>
                    f.name === file.name && f.size === file.size
                );

                if (!exists && selectedFiles.length < maxAllowed) {
                    if (file.size > 5 * 1024 * 1024) {
                        alert(`"${file.name}" túl nagy! Max 5MB.`);
                        return;
                    }

                    if (!['image/jpeg', 'image/jpg', 'image/png', 'image/webp'].includes(file.type)) {
                        alert(`"${file.name}" nem támogatott!`);
                        return;
                    }

                    selectedFiles.push(file);
                    dataTransfer.items.add(file);
                }
            });

            if (selectedFiles.length > maxAllowed) {
                alert(`Maximum ${maxAllowed} új képet adhatsz hozzá!`);
                selectedFiles = selectedFiles.slice(0, maxAllowed);
                dataTransfer = new DataTransfer();
                selectedFiles.forEach(f => dataTransfer.items.add(f));
            }

            this.files = dataTransfer.files;
            imageCount.textContent = `Új képek: ${selectedFiles.length}`;
            renderPreview();
        });

        function renderPreview() {
            const preview = document.getElementById('imagePreview');
            if (!preview) return;
            preview.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const col = document.createElement('div');
                    col.className = 'col-6 col-md-4';
                    col.innerHTML = `
                        <div class="card border-0 shadow-sm position-relative">
                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle" onclick="removeNewImage(${index})">✕</button>
                            <img src="${event.target.result}" class="card-img-top preview-thumb">
                            <div class="card-body p-2 text-center">
                                <small class="text-muted fw-bold">Új kép ${index + 1}</small><br>
                                <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                            </div>
                        </div>
                    `;
                    preview.appendChild(col);
                };
                reader.readAsDataURL(file);
            });
        }

        function removeNewImage(index) {
            selectedFiles.splice(index, 1);
            dataTransfer = new DataTransfer();
            selectedFiles.forEach(f => dataTransfer.items.add(f));

            const input = document.getElementById('images');
            if (input) {
                input.files = dataTransfer.files;
                document.getElementById('imageCount').textContent = `Új képek: ${selectedFiles.length}`;
            }
            renderPreview();
        }

        function deleteImage(url) {
            if (!confirm('Biztosan törlöd ezt a képet?')) return;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ _method: 'DELETE' })
            }).then(() => window.location.reload());
        }
    </script>
@endsection
