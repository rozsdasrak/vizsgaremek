<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\MessageController;

// ── Nyilvános útvonalak ──────────────────────────────────────────────────────

// Főoldal – legutóbbi hirdetések listája
Route::get('/', [HomeController::class, 'index'])->name('home');

// Keresés – cím/leírás/város alapján szűr, opcionálisan kategória szerint is
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Hirdetés részletei (bejelentkezés nélkül is megtekinthető)
Route::get('/ad/{id}', [AdController::class, 'show'])->name('ad.show');

// ── Csak vendégeknek (bejelentkezett user átirányítódik) ─────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/reg',    [LoginController::class, 'Reg'])->name('register');
    Route::post('/reg',   [LoginController::class, 'RegBtn']);

    Route::get('/login',  [LoginController::class, 'Login'])->name('login');
    Route::post('/login', [LoginController::class, 'LoginBtn']);
});

// ── Bejelentkezett felhasználóknak ───────────────────────────────────────────

Route::middleware('auth')->group(function () {

    // Profil megtekintése és szerkesztése
    Route::get('/profil',         [LoginController::class, 'Profil'])->name('profile');
    Route::post('/profil/update', [LoginController::class, 'UpdateProfile'])->name('profile.update');

    // Megtekintési előzmények
    Route::get('/elozmenyeim', [LoginController::class, 'ViewHistory'])->name('view.history');

    // Jelszócsere
    Route::get('/newpass',  [LoginController::class, 'NewPass'])->name('password.change');
    Route::post('/newpass', [LoginController::class, 'NewPassBtn'])->name('password.update');

    // Kijelentkezés
    Route::get('/logout', [LoginController::class, 'Logout'])->name('logout');

    // Fiók törlése (megerősítő oldal + végleges törlés)
    Route::get('/exit',  [LoginController::class, 'ConfirmDelete'])->name('account.confirm-delete');
    Route::post('/exit', [LoginController::class, 'DeleteAccount'])->name('account.delete');

    // Hirdetés feladása
    Route::get('/hirdetes/uj',     [AdController::class, 'create'])->name('ad.create');
    Route::post('/hirdetes/store', [AdController::class, 'store'])->name('ad.store');

    // Hirdetés szerkesztése és törlése (csak saját hirdetést!)
    Route::get('/hirdetes/{id}/szerkesztes',      [AdController::class, 'edit'])->name('ad.edit');
    Route::post('/hirdetes/{id}/update',          [AdController::class, 'update'])->name('ad.update');
    Route::delete('/hirdetes/{id}/torles',        [AdController::class, 'destroy'])->name('ad.delete');
    Route::delete('/hirdetes/{id}/kep/{imageId}', [AdController::class, 'deleteImage'])->name('ad.image.delete');

    // Kedvencek (hozzáadás/eltávolítás váltó)
    Route::post('/favorites/{ad}', [AdController::class, 'toggleFavorite'])->name('favorites.toggle');

    // Üzenetek
    Route::get('/uzenet',                             [MessageController::class, 'index'])->name('messages.index');
    Route::get('/uzenet/{adId}/beszelgetes/{userId}', [MessageController::class, 'conversation'])->name('messages.conversation');
    Route::post('/uzenet/{adId}/{receiverId}/kuldes', [MessageController::class, 'send'])->name('messages.send');
    Route::post('/uzenet/{messageId}/olvasva',        [MessageController::class, 'markAsRead'])->name('messages.markAsRead');
});

// ── Admin felület (bejelentkezett + admin szerepkör szükséges) ───────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard',        [AdminController::class, 'index'])->name('admin.dashboard');
    Route::delete('/ads/{id}',      [AdminController::class, 'deleteAd'])->name('admin.ads.delete');
    Route::post('/ads/{id}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.ads.toggle');
});
