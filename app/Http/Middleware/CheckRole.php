<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $usertype = Auth::user()->usertype;

        if (in_array($usertype, $roles)) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access');
    }
}