{{-- resources/views/ad-details.blade.php --}}

@extends('layout')

@section('title', $ad->title . ' - Dealr')

@section('content')
    <div class="container my-5">
        <div class="row">
            <!-- BAL OLDAL: Képgaléria -->
            <div class="col-lg-7 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        @if ($ad->images->count() > 0)
                            <!-- Főkép konténer nyilakkal MELLETTE -->
                            <div class="d-flex align-items-center mb-3">
                                <!-- Bal nyíl -->
                                <button class="gallery-side-btn me-2" onclick="changeStep(-1)" title="Előző">❮</button>

                                <div class="main-image-container flex-grow-1 position-relative text-center bg-light rounded overflow-hidden">
                                    <img src="{{ asset('storage/' . ($ad->mainImage->image_path ?? $ad->images[0]->image_path)) }}"
                                         id="displayedMainImage"
                                         class="img-fluid thumb-500-contain"
                                         style="cursor: zoom-in;"
                                         onclick="openLightbox()">
                                </div>

                                <!-- Jobb nyíl -->
                                <button class="gallery-side-btn ms-2" onclick="changeStep(1)" title="Következő">❯</button>
                            </div>

                            <!-- Thumbnail galéria alul -->
                            <div class="row g-2 px-5 justify-content-center">
                                @foreach ($ad->images as $index => $image)
                                    <div class="col-3 col-md-2">
                                        <img src="{{ asset('storage/' . $image->image_path) }}"
                                             class="img-thumbnail thumb-img {{ $index === 0 ? 'border-primary' : '' }}"
                                             style="height: 65px; width: 100%; object-fit: cover; cursor: pointer;"
                                             onclick="updateMainImage({{ $index }})">
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center thumb-500-contain rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" width="96" height="96" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                                    <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                                    <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- JOBB OLDAL: Részletek és Eladó adatai -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h2 class="fw-bold mb-3">{{ $ad->title }}</h2>
                        <h3 class="text-primary fw-bold mb-4">{{ number_format($ad->price, 0, ',', ' ') }} Ft</h3>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Kategória:</span>
                                <span class="fw-semibold">{{ $ad->category->category_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Helyszín:</span>
                                <span class="fw-semibold">{{ $ad->city }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Megtekintések:</span>
                                <span class="fw-semibold">{{ $ad->view_count }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Feltöltve:</span>
                                <span class="fw-semibold">{{ $ad->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <hr>

                        @auth
                            <form action="{{ route('favorites.toggle', $ad->ad_id) }}" method="POST" class="mb-3">
                                @csrf
                                <button type="submit" class="btn {{ $isFavorited ? 'btn-danger' : 'btn-outline-danger' }} w-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z" />
                                    </svg>
                                    {{ $isFavorited ? 'Kedvencekből eltávolítás' : 'Kedvencekhez adás' }}
                                </button>
                            </form>
                        @endauth

                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">Eladó</h6>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3 text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" /><path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1v-1c0-1-1-4-6-4s-6 3-6 4v1a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold">{{ $ad->user->username }}</p>
                                        <p class="mb-0 text-muted small">{{ $ad->user->city ?? 'Nincs megadva' }}</p>
                                    </div>
                                </div>

                                @auth
                                    @if ($ad->user_id !== Auth::id())
                                        <a href="{{ route('messages.conversation', ['adId' => $ad->ad_id, 'userId' => $ad->user_id]) }}" class="btn btn-primary w-100 mb-2">Üzenet küldése</a>

                                        @if ($ad->user->phone)
                                            <button type="button" class="btn btn-outline-primary w-100" id="showPhoneBtn" onclick="showPhone()">Telefonszám mutatása</button>
                                            <div class="card border-0 shadow-sm mt-2 d-none" id="phoneNumber">
                                                <div class="card-body bg-success bg-opacity-10 text-center py-2">
                                                    <h5 class="mb-0 fw-bold text-success">{{ $ad->user->phone }}</h5>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <div class="alert alert-info py-2 mb-2">
                                            <small>Ez a te hirdetésed</small>
                                        </div>
                                        <a href="{{ route('ad.edit', $ad->ad_id) }}" class="btn btn-outline-primary w-100">Hirdetés szerkesztése</a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100">Bejelentkezés az elérhetőségekhez</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leírás -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Leírás</h5>
                        <p class="text-muted description-prewrap">{{ $ad->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasonló hirdetések -->
        @if ($relatedAds->count() > 0)
            <div class="row mt-5">
                <div class="col-12">
                    <h4 class="fw-bold mb-4">Hasonló hirdetések</h4>
                    <div class="row g-4">
                        @foreach ($relatedAds as $relatedAd)
                            <div class="col-6 col-md-3">
                                <a href="{{ route('ad.show', $relatedAd->ad_id) }}" class="text-decoration-none">
                                    <div class="card h-100 border-0 shadow-sm simple-hover-card">
                                        @if ($relatedAd->mainImage)
                                            <img src="{{ asset('storage/' . $relatedAd->mainImage->image_path) }}" class="card-img-top thumb-150" style="height: 150px; object-fit: cover;">
                                        @endif
                                        <div class="card-body">
                                            <h6 class="card-title text-truncate text-dark">{{ $relatedAd->title }}</h6>
                                            <p class="fw-bold text-primary mb-0">{{ number_format($relatedAd->price, 0, ',', ' ') }} Ft</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- LIGHTBOX MODAL -->
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 text-center position-relative d-flex align-items-center justify-content-center">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" style="z-index: 1051;"></button>
                    <button class="gallery-side-btn modal-nav start-0 position-absolute m-3" onclick="changeStep(-1)">❮</button>
                    <img src="" id="lightboxImage" class="img-fluid rounded shadow-lg" style="max-height: 90vh;">
                    <button class="gallery-side-btn modal-nav end-0 position-absolute m-3" onclick="changeStep(1)">❯</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const images = [@foreach($ad->images as $img) "{{ asset('storage/'.$img->image_path) }}", @endforeach];
        let currentIndex = 0;

        function updateMainImage(index) {
            if (images.length === 0) return;
            currentIndex = index;
            document.getElementById('displayedMainImage').src = images[currentIndex];
            const lbImg = document.getElementById('lightboxImage');
            if(lbImg) lbImg.src = images[currentIndex];

            document.querySelectorAll('.thumb-img').forEach((img, i) => {
                img.classList.toggle('border-primary', i === currentIndex);
            });
        }

        function changeStep(step) {
            if (images.length <= 1) return;
            currentIndex = (currentIndex + step + images.length) % images.length;
            updateMainImage(currentIndex);
        }

        function openLightbox() {
            if (images.length === 0) return;
            document.getElementById('lightboxImage').src = images[currentIndex];
            new bootstrap.Modal(document.getElementById('lightboxModal')).show();
        }

        function showPhone() {
            document.getElementById('showPhoneBtn').classList.add('d-none');
            document.getElementById('phoneNumber').classList.remove('d-none');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === "ArrowLeft") changeStep(-1);
            if (e.key === "ArrowRight") changeStep(1);
        });
    </script>
@endsection
