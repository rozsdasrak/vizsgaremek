{{-- resources/views/search.blade.php --}}

@extends('layout')

@section('title', 'Keresés - Dealr')

@section('content')

    <div class="container my-5">
        <!-- Search Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">
                    @if ($query)
                        Keresési eredmények: "{{ $query }}"
                    @else
                        Összes hirdetés
                    @endif
                </h2>
                <p class="text-muted">{{ $ads->total() }} hirdetés találva</p>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('search') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="q" placeholder="Mit keresel?"
                                value="{{ $query }}">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="category">
                                <option value="">Minden kategória</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->category_id }}"
                                        {{ $categoryId == $category->category_id ? 'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Keresés</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results -->
        @if ($ads->count() > 0)
            <div class="row g-4">
                @foreach ($ads as $ad)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('ad.show', $ad->ad_id) }}" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm simple-hover-card">
                                @if ($ad->mainImage)
                                    <img src="{{ asset('storage/' . $ad->mainImage->image_path) }}"
                                        class="card-img-top thumb-200" alt="{{ $ad->title }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center thumb-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                                            fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                                            <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z" />
                                            <path
                                                d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title text-truncate text-dark">{{ $ad->title }}</h6>
                                    <p class="fw-bold text-primary mb-1">{{ number_format($ad->price, 0, ',', ' ') }} Ft
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                            class="me-1">
                                            <path
                                                d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                                        </svg>
                                        {{ $ad->city }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5">
                {{ $ads->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                    class="text-muted mb-3" viewBox="0 0 16 16">
                    <path
                        d="M6 .5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1H9v1.07a7.001 7.001 0 0 1 3.274 12.474l.601.602a.5.5 0 0 1-.707.708l-.746-.746A6.97 6.97 0 0 1 8 16a6.97 6.97 0 0 1-3.422-.892l-.746.746a.5.5 0 0 1-.707-.708l.602-.602A7.001 7.001 0 0 1 7 2.07V1h-.5A.5.5 0 0 1 6 .5zm2.5 5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9V5.5zM.86 5.387A2.5 2.5 0 1 1 4.387 1.86 8.035 8.035 0 0 0 .86 5.387zM11.613 1.86a2.5 2.5 0 1 1 3.527 3.527 8.035 8.035 0 0 0-3.527-3.527z" />
                </svg>
                <h5 class="text-muted">Nincs találat</h5>
                <p class="text-muted">Próbálj meg más keresési kifejezést használni.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Vissza a főoldalra</a>
            </div>
        @endif
    </div>
@endsection
