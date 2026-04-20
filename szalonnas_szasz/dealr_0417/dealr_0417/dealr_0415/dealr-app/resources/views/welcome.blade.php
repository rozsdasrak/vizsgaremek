@extends('layout')

@section('title', 'Dealr - Vásárlás és Eladás')

@section('content')

    <!-- Hero Section -->
    <div class="hero-gradient py-5">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white mb-4 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-3 animate-slide-up">Vásárolj és adj el könnyedén</h1>
                    <p class="lead mb-4 animate-slide-up animation-delay-1">Több ezer termék, egy helyen. Találd
                        meg, amit keresel!</p>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow-lg border-0 search-card animate-slide-up search-card-rounded animation-delay-2">
                        <div class="card-body p-4">
                            <form action="{{ route('search') }}" method="GET">
                                <div class="input-group input-group-lg">
                                    <input type="text" class="form-control border-0 search-input search-input-left" name="q"
                                        placeholder="Mit keresel?" value="{{ request('q') }}">
                                    <button class="btn btn-primary px-4 search-button-right" type="submit">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                            <path
                                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="container my-5 py-4">
        <div class="text-center mb-5 animate-slide-up">
            <h2 class="fw-bold mb-2 text-gradient">Népszerű kategóriák</h2>
            <p class="text-muted">Böngéssz a legnépszerűbb kategóriák között</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <a href="{{ route('search', ['category' => 1]) }}" class="category-circle-card text-center">
                    <div class="category-circle-wrapper">
                        <img src="{{ asset('images/szabadido.jpg') }}" class="category-circle-image" alt="Szabadidő">
                    </div>
                    <h6 class="category-circle-title">Szabadidő, sport</h6>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('search', ['category' => 2]) }}" class="category-circle-card text-center">
                    <div class="category-circle-wrapper">
                        <img src="{{ asset('images/muszaki.jpg') }}" class="category-circle-image" alt="Műszaki">
                    </div>
                    <h6 class="category-circle-title">Műszaki cikkek</h6>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('search', ['category' => 3]) }}" class="category-circle-card text-center">
                    <div class="category-circle-wrapper">
                        <img src="{{ asset('images/otthon.jpg') }}" class="category-circle-image" alt="Otthon">
                    </div>
                    <h6 class="category-circle-title">Otthon, háztartás</h6>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('search', ['category' => 4]) }}" class="category-circle-card text-center">
                    <div class="category-circle-wrapper">
                        <img src="{{ asset('images/divat.jpg') }}" class="category-circle-image" alt="Divat">
                    </div>
                    <h6 class="category-circle-title">Divat, ruházat</h6>
                </a>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="py-5 hero-products-bg">
        <div class="container">
            <div class="text-center mb-5 animate-slide-up">
                <h2 class="fw-bold mb-2 text-gradient">Népszerű termékek</h2>
                <p class="text-muted">Fedezd fel a legfrissebb hirdetéseket </p>
            </div>
            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('ad.show', $product['id']) }}" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm product-card-hover">
                                <div class="product-image-wrapper">
                                    <img src="{{ asset('storage/' . $product['image']) }}" class="card-img-top thumb-200"
                                        alt="{{ $product['name'] }}">
                                    <div class="product-price-badge">
                                        {{ $product['price'] }}
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title text-truncate text-dark fw-bold mb-2">{{ $product['name'] }}</h6>
                                    <p class="text-muted small mb-0">
                                        <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"
                                            class="me-1">
                                            <path
                                                d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z" />
                                        </svg>
                                        {{ $product['location'] }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
