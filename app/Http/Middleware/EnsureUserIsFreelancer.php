<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsFreelancer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('freelancer')->check()) {
            return redirect()->route('login')->with('error', 'هذه الصفحة متاحة للفري لانسرز فقط');
        }

        return $next($request);
    }
}
