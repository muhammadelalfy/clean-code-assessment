<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('client')->check() || Auth::guard('freelancer')->check()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'يجب تسجيل الدخول للوصول لهذه الصفحة',
            ], 401);
        }

        return redirect()->route('login')->with('error', 'يجب تسجيل الدخول للوصول لهذه الصفحة');
    }
}
