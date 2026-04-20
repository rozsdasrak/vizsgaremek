<?php
// app/Http/Middleware/CheckAdmin.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in and is admin
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            abort(403, 'Nincs jogosultságod ehhez az oldalhoz.');
        }

        return $next($request);
    }
}
