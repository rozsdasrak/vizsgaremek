<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ad;
use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    // Főoldal – a legutóbbi 8 aktív hirdetést adja át a nézetnek
    public function index()
    {
        $ads = Ad::with(['user', 'category', 'mainImage'])
            ->where('status', 'aktiv')
            ->latest()
            ->take(8)
            ->get();

        // Az adatokat egyszerű tömbbe alakítjuk, amit a blade könnyen használhat
        $products = $ads->map(fn($ad) => [
            'id'       => $ad->ad_id,
            'name'     => $ad->title,
            'price'    => number_format($ad->price, 0, ',', ' ') . ' Ft',
            'location' => $ad->city,
            'image'    => $ad->mainImage?->image_path ?? 'placeholder.jpg',
        ]);

        return view('welcome', compact('products'));
    }

    // Keresés – cím, leírás, város alapján; opcionálisan kategória szerint is szűr
    public function search(Request $request)
    {
        $query      = $request->input('q');
        $categoryId = $request->input('category');

        $ads = Ad::with(['user', 'category', 'mainImage'])
            ->where('status', 'aktiv')
            ->when($query, fn($q) =>
                $q->where(fn($q) =>
                    $q->where('title',       'like', "%{$query}%")
                      ->orWhere('description', 'like', "%{$query}%")
                      ->orWhere('city',        'like', "%{$query}%")
                )
            )
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('search', compact('ads', 'categories', 'query', 'categoryId'));
    }
}
