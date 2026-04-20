<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ad;
use App\Models\AdImage;
use App\Models\AdView;
use App\Models\Favorite;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LoginController extends Controller
{
    // Regisztrációs oldal megjelenítése
    public function Reg()
    {
        return view('register');
    }

    // Regisztráció feldolgozása: validálás, felhasználó létrehozása, automatikus bejelentkezés
    public function RegBtn(Request $req)
    {
        $req->validate([
            'username'              => 'required|between:3,50|unique:users,username',
            'email'                 => 'required|max:100|email|unique:users,email',
            'password'              => ['required', 'confirmed', Password::min(8)->letters()->numbers()->mixedCase()->symbols()],
            'password_confirmation' => 'required',
            'phone'                 => ['nullable', 'regex:/^(\+36|06)[0-9]{9}$/'],
            'city'                  => 'nullable|between:3,50',
        ], [
            '*.required'             => 'Kötelező kitölteni!',
            'username.between'       => 'A név 3 és 50 közt legyen!',
            'username.unique'        => 'Foglalt felhasználónév!',
            'email.email'            => 'Érvénytelen e-mail cím!',
            'email.unique'           => 'Ez a cím már foglalt!',
            'password.confirmed'     => 'A két jelszó nem egyezik meg!',
            'password.min'           => 'A jelszó legalább 8 karakter legyen!',
            'password.numbers'       => 'A jelszó tartalmazzon legalább 1 számot!',
            'password.mixed'         => 'A jelszó tartalmazzon legalább 1 nagybetűt!',
            'password.symbols'       => 'A jelszó tartalmazzon legalább 1 speciális karaktert!',
            'phone.regex'            => 'Érvénytelen telefonszám! Formátum: +36301234567 vagy 06301234567',
        ]);

        $user = User::create([
            'username' => $req->username,
            'email'    => $req->email,
            'password' => Hash::make($req->password),
            'phone'    => $req->phone,
            'city'     => $req->city,
        ]);

        Auth::login($user);

        return redirect('/')->with('siker', "Sikeresen regisztráltál, {$req->username}!");
    }

    // Bejelentkezési oldal megjelenítése
    public function Login()
    {
        return view('login');
    }

    // Bejelentkezés feldolgozása
    public function LoginBtn(Request $req)
    {
        $req->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            '*.required'  => 'Kötelező kitölteni!',
            'email.email' => 'Érvénytelen e-mail cím!',
        ]);

        if (Auth::attempt(['email' => $req->email, 'password' => $req->password])) {
            // Session újragenerálása session fixation támadás ellen
            $req->session()->regenerate();
            return redirect('/')->with('siker', 'Szia ' . Auth::user()->username . '!');
        }

        return redirect('/login')->with('kudarc', 'Hibás e-mail cím vagy jelszó!');
    }

    // Kijelentkezés
    public function Logout()
    {
        Auth::logout();
        return redirect('/')->with('siker', 'Sikeresen kilépett!');
    }

    // Profil oldal: saját hirdetések + kedvencek
    public function Profil()
    {
        $user = Auth::user();

        $activeAds = Ad::with(['mainImage', 'category'])
            ->where('user_id', $user->user_id)
            ->where('status', 'aktiv')
            ->latest()
            ->get();

        $favorites = Favorite::with(['ad.mainImage', 'ad.category'])
            ->where('user_id', $user->user_id)
            ->latest()
            ->get();

        return view('profil', compact('user', 'activeAds', 'favorites'));
    }

    // Megtekintési előzmények (utolsó 50 hirdetés)
    public function ViewHistory()
    {
        $user = Auth::user();

        $viewedAds = AdView::with(['ad.mainImage', 'ad.category', 'ad.user'])
            ->where('user_id', $user->user_id)
            ->whereHas('ad') // csak létező hirdetéseket mutatunk
            ->orderBy('viewed_at', 'desc')
            ->take(50)
            ->get();

        return view('view-history', compact('user', 'viewedAds'));
    }

    // Jelszócsere oldal megjelenítése
    public function NewPass()
    {
        return view('newpass');
    }

    // Jelszócsere feldolgozása
    public function NewPassBtn(Request $req)
    {
        $req->validate([
            'current_password'          => 'required',
            'new_password'              => ['required', 'confirmed', Password::min(8)->letters()->numbers()->mixedCase()->symbols()->uncompromised()],
            'new_password_confirmation' => 'required',
        ], [
            'current_password.required'          => 'Add meg a jelenlegi jelszavad!',
            'new_password.required'              => 'Add meg az új jelszót!',
            'new_password.confirmed'             => 'A két jelszó nem egyezik meg!',
            'new_password.min'                   => 'Az új jelszó legalább 8 karakter legyen!',
            'new_password.numbers'               => 'Az új jelszó tartalmazzon legalább 1 számot!',
            'new_password.mixed'                 => 'Az új jelszó tartalmazzon legalább 1 nagybetűt!',
            'new_password.symbols'               => 'Az új jelszó tartalmazzon legalább 1 speciális karaktert!',
            'new_password.uncompromised'         => 'Ez a jelszó érintett adatvédelmi incidensben, válassz másikat!',
            'new_password_confirmation.required' => 'Erősítsd meg az új jelszót!',
        ]);

        $user = Auth::user();

        if (!Hash::check($req->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'A jelenlegi jelszó helytelen!'])->withInput();
        }

        if (Hash::check($req->new_password, $user->password)) {
            return back()->withErrors(['new_password' => 'Az új jelszó nem lehet ugyanaz, mint a régi!'])->withInput();
        }

        $user->update(['password' => Hash::make($req->new_password)]);

        return redirect()->route('profile')->with('siker', 'Jelszó sikeresen megváltoztatva!');
    }

    // Profil adatok frissítése (e-mail, telefon, város)
    public function UpdateProfile(Request $req)
    {
        $user = Auth::user();

        $req->validate([
            'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
            'phone' => ['nullable', 'regex:/^(\+36|06)[0-9]{9}$/'],
            'city'  => 'nullable|between:3,50',
        ], [
            'email.required' => 'Az e-mail cím megadása kötelező!',
            'email.email'    => 'Érvénytelen e-mail cím!',
            'email.unique'   => 'Ez az e-mail cím már foglalt!',
            'phone.regex'    => 'Érvénytelen telefonszám! Formátum: +36301234567 vagy 06301234567',
            'city.between'   => 'A város neve 3 és 50 karakter között legyen!',
        ]);

        $user->update([
            'email' => $req->email,
            'phone' => $req->phone,
            'city'  => $req->city,
        ]);

        return back()->with('siker', 'Profil sikeresen frissítve!');
    }

    // Fiók törlési megerősítő oldal
    public function ConfirmDelete()
    {
        return view('confirm-delete');
    }

    // Fiók törlése: jelszó megerősítés után törli a képeket, kijelentkezik, majd törli a usert
    public function DeleteAccount(Request $req)
    {
         $req->validate(['password' => 'required'], [
        'password.required' => 'Add meg a jelszavad a megerősítéshez!',
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (!Hash::check($req->password, $user->password)) {
        return back()->withErrors(['password' => 'Helytelen jelszó!'])->withInput();
    }

    // 1. Kapcsolatok betöltése, hogy hozzáférjünk a fájlnevekhez
    $user->load(['ads.images', 'profileImage']);

    // 2. Hirdetés képek fizikai törlése a tárhelyről (public/storage/...)
    foreach ($user->ads as $ad) {
        foreach ($ad->images as $image) {
            $path = public_path('storage/' . $image->image_path);
            if (file_exists($path)) {
                @unlink($path); // @ jel elnyomja a hibát, ha a fájl már nincs ott
            }
        }
    }

    // 3. Profilkép fizikai törlése
    if ($user->profileImage) {
        $profilePath = public_path('storage/' . $user->profileImage->image_path);
        if (file_exists($profilePath)) {
            @unlink($profilePath);
        }
    }

    // 4. A FELHASZNÁLÓ VÉGLEGES TÖRLÉSE
    // Mivel a User modellben van SoftDeletes, a sima ->delete() nem törölne véglegesen.
    // A ->forceDelete() viszont igen, és ez indítja be az SQL-ben az ON DELETE CASCADE-et!
    $user->forceDelete();

    // 5. Kijelentkeztetés és takarítás
    Auth::logout();
    $req->session()->invalidate();
    $req->session()->regenerateToken();

    return redirect('/')->with('siker', 'Fiókodat és minden kapcsolódó adatodat (hirdetések, képek) véglegesen töröltük.');
    }
}
