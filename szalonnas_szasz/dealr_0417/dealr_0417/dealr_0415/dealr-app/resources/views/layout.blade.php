{{-- resources/views/layout.blade.php --}}
{{-- Ez a fő sablon fájl. Minden többi oldal ebből "örökli" a fejlécet és láblécet. --}}

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- @yield() egy "helyet" foglal le, amit az al-oldalak @section()-nel töltenek ki --}}
    <title>@yield('title', 'Dealr - Vásárlás és Eladás')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('css/pages.css') }}" rel="stylesheet">
    <link href="{{ asset('css/messages.css') }}" rel="stylesheet">
</head>

<body>
    {{-- ── Navigációs sáv ─────────────────────────────────────────────────── --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            {{-- Logo / Márkanév --}}
            <a class="navbar-brand fw-bold fs-4 brand-primary" href="/">Dealr</a>

            {{-- Hamburger gomb mobilon --}}
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                {{-- Középső navigációs linkek --}}
                <ul class="navbar-nav mx-auto">

                    {{-- Ezek a linkek csak bejelentkezett felhasználóknak jelennek meg --}}
                    @auth
                        {{-- Üzenet ikon olvasatlan számláló badge-dzsel --}}
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="{{ route('messages.index') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                                </svg>
                                Üzenetek
                                @if (Auth::user()->unreadMessageCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger message-badge-count">
                                        {{ Auth::user()->unreadMessageCount }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('ad.create') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                </svg>
                                Hirdetés feladása
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile') }}">Profil</a>
                        </li>
                    @endauth
                </ul>

                {{-- Jobb oldali gombok --}}
                <div class="d-flex gap-2">
                    @auth
                        {{-- Admin gomb csak adminoknak --}}
                        @if (Auth::user()->isAdmin())
                            <a class="btn btn-outline-danger" href="{{ route('admin.dashboard') }}">Admin</a>
                        @endif
                        <a class="btn btn-outline-primary" href="{{ route('profile') }}">Profil</a>
                        <a class="btn btn-primary" href="{{ route('logout') }}">Kijelentkezés</a>
                    @else
                        <a class="btn btn-outline-primary" href="{{ route('login') }}">Bejelentkezés</a>
                        <a class="btn btn-primary" href="{{ route('register') }}">Regisztráció</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ── Oldaltartalom ───────────────────────────────────────────────────── --}}
    <div class="content-wrapper">

        {{-- Flash üzenetek (siker / hiba) – minden oldalon megjelennek, ha van --}}
        @if (session('siker') || session('kudarc'))
            <div class="container mt-3">
                @if (session('siker'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('siker') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('kudarc'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('kudarc') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>
        @endif

        {{-- Al-oldalak ide töltik be a tartalmát --}}
        @yield('content')
    </div>

    {{-- ── Lábléc ──────────────────────────────────────────────────────────── --}}
    <footer class="bg-light py-4 border-top">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h5 class="fw-bold mb-3 brand-primary">Dealr</h5>
                    <p class="text-muted small">A legegyszerűbb módja a vásárlásnak és eladásnak.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted small mb-2">Kövess minket</p>
                    <div class="d-flex gap-3 justify-content-md-end">
                        <a href="#" class="text-muted">
                            {{-- Facebook ikon --}}
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-muted">
                            {{-- Instagram ikon --}}
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center text-muted small">
                {{-- date('Y') mindig az aktuális évet írja ki --}}
                <p class="mb-0">&copy; {{ date('Y') }} Dealr. Minden jog fenntartva.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
