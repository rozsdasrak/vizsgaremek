{{-- resources/views/register.blade.php --}}

@extends('layout')

@section('title', 'Regisztráció - Dealr')

@section('content')
    <div class="col-md-9 auth-form-container">
        <h1 class="text-center py-3">Regisztráció</h1>

        <div class="card mx-auto w-75">
            <form class="card-body" action="/reg" method="POST">
                @csrf {{-- CSRF token: védi a formot --}}

                {{-- * = kötelező mező --}}
                <label class="form-label" for="username"><span class="text-danger">*</span> Felhasználónév:</label>
                <input class="form-control" type="text" name="username" id="username" value="{{ old('username') }}">
                @error('username')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="email"><span class="text-danger">*</span> E-mail:</label>
                <input class="form-control" type="text" name="email" id="email" value="{{ old('email') }}">
                @error('email')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="password"><span class="text-danger">*</span> Jelszó:</label>
                <input class="form-control" type="password" name="password" id="password">
                <p class="text-muted small">Kis- és nagybetű, szám, speciális karakter, min. 8 karakter</p>
                @error('password')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="password_confirmation"><span class="text-danger">*</span> Jelszó újra:</label>
                <input class="form-control" type="password" name="password_confirmation" id="password_confirmation">
                @error('password_confirmation')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="phone">Telefonszám:</label>
                <input class="form-control" type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+36301234567 vagy 06301234567">
                @error('phone')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="city">Város:</label>
                <input class="form-control" type="text" name="city" id="city" value="{{ old('city') }}">
                @error('city')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <button class="btn btn-primary mt-4 w-100" type="submit">Regisztrál</button>
            </form>
        </div>
    </div>
@endsection
