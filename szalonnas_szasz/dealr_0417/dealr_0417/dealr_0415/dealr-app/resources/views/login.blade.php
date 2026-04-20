{{-- resources/views/login.blade.php --}}

@extends('layout')

@section('title', 'Belépés - Dealr')

@section('content')
    <div class="col-md-9 auth-form-container">
        <h1 class="text-center py-3">Belépés</h1>

        <div class="card mx-auto w-50">
            {{-- A form a /login POST útvonalra küldi az adatokat --}}
            <form class="card-body" action="/login" method="POST">
                @csrf {{-- CSRF token: véd az oldalközi kérés-hamisítás ellen --}}

                <label class="form-label" for="email">E-mail:</label>
                <input class="form-control" type="text" name="email" id="email" value="{{ old('email') }}">
                @error('email')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <label class="form-label mt-4" for="password">Jelszó:</label>
                <input class="form-control" type="password" name="password" id="password">
                @error('password')
                    <p class="text-danger">{{ $message }}</p>
                @enderror

                <button class="btn btn-primary mt-4 w-100" type="submit">Belépés</button>
            </form>
        </div>
    </div>
@endsection
