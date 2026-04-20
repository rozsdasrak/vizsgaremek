<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ad;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\AdView;
use App\Models\AdImage;
use Illuminate\Support\Facades\Auth;

class AdController extends Controller
{
    // Hirdetés részletes oldala
    public function show($id)
    {
        $ad = Ad::with(['user', 'category', 'images'])->findOrFail($id);

        // Megtekintés számlálása
        $ad->increment('view_count');

        // Ha be van jelentkezve: rögzítjük a megtekintési előzményt
        if (Auth::check()) {
            AdView::updateOrCreate(
                ['user_id' => Auth::id(), 'ad_id' => $id],
                ['viewed_at' => now()]
            );
        }

        // Megnézzük, hogy a felhasználó kedvencelte-e már ezt a hirdetést
        $isFavorited = Auth::check()
            && Favorite::where('user_id', Auth::id())->where('ad_id', $id)->exists();

        // Kapcsolódó hirdetések (ugyanabból a kategóriából, max 4 db)
        $relatedAds = Ad::with(['mainImage'])
            ->where('category_id', $ad->category_id)
            ->where('ad_id', '!=', $ad->ad_id)
            ->where('status', 'aktiv')
            ->take(4)
            ->get();

        return view('ad-details', compact('ad', 'isFavorited', 'relatedAds'));
    }

    // Új hirdetés feladó űrlap
    public function create()
    {
        $categories = Category::all();
        return view('ad-create', compact('categories'));
    }

    // Új hirdetés mentése az adatbázisba
    public function store(Request $request)
    {
        $request->validate(
            $this->adRules(),
            $this->adMessages()
        );

        $ad = Ad::create([
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'city'        => $request->city,
            'status'      => 'aktiv',
        ]);

        $this->uploadImages($request->file('images'), $ad->ad_id);

        return redirect()->route('ad.show', $ad->ad_id)->with('siker', 'Hirdetés sikeresen feladva!');
    }

    // Hirdetés szerkesztő űrlap (csak a saját hirdetés szerkeszthető)
    public function edit($id)
    {
        $ad = Ad::with('images')->findOrFail($id);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nincs jogosultságod ehhez a hirdetéshez!');
        }

        $categories = Category::all();
        return view('ad-edit', compact('ad', 'categories'));
    }

    // Hirdetés adatainak frissítése
    public function update(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);

        if ($ad->user_id != Auth::id()) {
            abort(403, 'Nincs jogosultságod ehhez a hirdetéshez!');
        }

        $request->validate(
            $this->adRules(isUpdate: true),
            $this->adMessages()
        );

        $ad->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'price'       => $request->price,
            'city'        => $request->city,
        ]);

        // Ha új képeket töltöttek fel, ellenőrizzük hogy nem lép-e túl 5-ön
        if ($request->hasFile('images')) {
            $currentCount = $ad->images()->count();
            $newCount     = count($request->file('images'));

            if ($currentCount + $newCount > 5) {
                return back()
                    ->withErrors(['images' => "Maximum 5 kép lehet! Jelenleg {$currentCount} van, {$newCount} újat próbálsz feltölteni."])
                    ->withInput();
            }

            $this->uploadImages($request->file('images'), $ad->ad_id, $currentCount);
        }

        return redirect()->route('ad.show', $ad->ad_id)->with('siker', 'Hirdetés sikeresen frissítve!');
    }

    // Hirdetés törlése (képfájlokkal együtt)
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nincs jogosultságod ehhez a hirdetéshez!');
        }

        // Képfájlok törlése a tárhelyről
        foreach ($ad->images as $image) {
            $path = public_path('storage/' . $image->image_path);
            if (file_exists($path)) unlink($path);
        }

        // Az adatbázisból a hirdetés törlése cascade-del törli a képeket is
        $ad->delete();

        return redirect()->route('profile')->with('siker', 'Hirdetés sikeresen törölve!');
    }

    // Egy kép törlése a hirdetésről (legalább 1 képnek maradnia kell)
    public function deleteImage($adId, $imageId)
    {
        $ad = Ad::findOrFail($adId);

        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nincs jogosultságod ehhez a hirdetéshez!');
        }

        if ($ad->images()->count() <= 1) {
            return back()->withErrors(['error' => 'Legalább 1 képnek maradnia kell a hirdetésen!']);
        }

        $image = AdImage::where('ad_id', $adId)->where('image_id', $imageId)->firstOrFail();

        $path = public_path('storage/' . $image->image_path);
        if (file_exists($path)) unlink($path);

        $wasMain = $image->is_main;
        $image->delete();

        // Ha a törölt kép volt a főkép, a következő legyen az
        if ($wasMain) {
            $ad->images()->first()?->update(['is_main' => true]);
        }

        return back()->with('siker', 'Kép törölve!');
    }

    // Kedvenc hozzáadása / eltávolítása
    public function toggleFavorite($adId)
    {
        $existing = Favorite::where('user_id', Auth::id())->where('ad_id', $adId)->first();

        if ($existing) {
            $existing->delete();
            return back()->with('siker', 'Eltávolítva a kedvencekből!');
        }

        Favorite::create(['user_id' => Auth::id(), 'ad_id' => $adId]);
        return back()->with('siker', 'Hozzáadva a kedvencekhez!');
    }

    // ── Segédfüggvények ──────────────────────────────────────────────────────

    // Képfeltöltés: a fájlokat a public/storage/ad_images mappába menti
    private function uploadImages(array $images, int $adId, int $startIndex = 0): void
    {
        $uploadPath = public_path('storage/ad_images');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Egyedi azonosító, hogy két azonos nevű fájl ne írja felül egymást
        $uniqueId = time() . '_' . bin2hex(random_bytes(4));

        foreach ($images as $index => $image) {
            $filename = sprintf(
                'ad_%d_%s_%d.%s',
                $adId,
                $uniqueId,
                $startIndex + $index,
                $image->getClientOriginalExtension()
            );

            $image->move($uploadPath, $filename);

            AdImage::create([
                'ad_id'      => $adId,
                'image_path' => 'ad_images/' . $filename,
                // Csak az első batch első képe lesz a főkép
                'is_main'    => ($startIndex === 0 && $index === 0),
            ]);
        }
    }

    // Hirdetés validációs szabályok (store és update esetén is használva)
    private function adRules(bool $isUpdate = false): array
    {
        return [
            'title'       => 'required|between:5,100',
            'description' => 'required|min:20|max:5000',
            'price'       => 'required|numeric|min:0|max:99999999.99',
            'category_id' => 'required|exists:categories,category_id',
            'city'        => 'required|between:3,50',
            // Update esetén a képek nem kötelezők (már vannak feltöltve)
            'images'      => $isUpdate ? 'nullable|array|max:5' : 'required|array|min:1|max:5',
            'images.*'    => 'image|mimes:jpeg,jpg,png,webp|max:5120',
        ];
    }

    // Magyar hibaüzenetek a validációhoz
    private function adMessages(): array
    {
        return [
            'title.required'       => 'A hirdetés címe kötelező!',
            'title.between'        => 'A cím 5 és 100 karakter között legyen!',
            'description.required' => 'A leírás kötelező!',
            'description.min'      => 'A leírás legalább 20 karakter legyen!',
            'description.max'      => 'A leírás maximum 5000 karakter lehet!',
            'price.required'       => 'Az ár megadása kötelező!',
            'price.numeric'        => 'Az ár csak szám lehet!',
            'price.min'            => 'Az ár nem lehet negatív!',
            'price.max'            => 'Az ár túl magas!',
            'category_id.required' => 'Válassz kategóriát!',
            'category_id.exists'   => 'Érvénytelen kategória!',
            'city.required'        => 'A város megadása kötelező!',
            'city.between'         => 'A város neve 3 és 50 karakter között legyen!',
            'images.required'      => 'Legalább 1 kép feltöltése kötelező!',
            'images.min'           => 'Legalább 1 képet tölts fel!',
            'images.max'           => 'Maximum 5 képet tölthetsz fel!',
            'images.*.image'       => 'Csak kép fájlokat tölthetsz fel!',
            'images.*.mimes'       => 'Csak JPEG, JPG, PNG, WEBP formátum engedélyezett!',
            'images.*.max'         => 'Egy kép maximum 5MB lehet!',
        ];
    }
}
