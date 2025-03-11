<?php

namespace App\Http\Controllers\Middleware;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RedirectIfAuthenticated extends Controller
{
    public function handle(Request $request, Closure $next, ...$guards)
{
    if (Auth::check()) {
        return redirect('/user/HomeUser');
    }

    return $next($request);
}
}
