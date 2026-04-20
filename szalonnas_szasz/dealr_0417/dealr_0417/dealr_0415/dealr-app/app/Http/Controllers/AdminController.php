<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ad;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    //Display admin dashboard with all ads
    public function index(Request $request)
    {
        // Get search query
        $search = $request->input('search');

        // Query ads with relationships
        $ads = Ad::with(['user', 'category', 'images'])
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('username', 'like', "%{$search}%");
                    });
            })
            ->latest('created_at')
            ->paginate(20);

        // Get statistics
        $stats = [
            'total_ads' => Ad::count(),
            'active_ads' => Ad::where('status', 'aktiv')->count(),
            'total_users' => User::count(),
        ];

        return view('admin.dashboard', compact('ads', 'stats', 'search'));
    }

    // Delete an ad
    public function deleteAd($id)
    {
        $ad = Ad::findOrFail($id);

        // Delete all images from storage
        foreach ($ad->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        // Delete the ad (will cascade delete images from DB)
        $ad->delete();

        return back()->with('siker', 'Hirdetés sikeresen törölve!');
    }

    // Toggle ad status (active/inactive)
    public function toggleStatus($id)
    {
        $ad = Ad::findOrFail($id);

        // Toggle status
        $ad->status = $ad->status === 'aktiv' ? 'inaktiv' : 'aktiv';
        $ad->save();

        return back()->with('siker', 'Hirdetés státusza megváltoztatva!');
    }
}
