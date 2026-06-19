<?php

namespace App\Http\Middleware;

use App\Enums\MemberType;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('login')->with('error', 'هذه الصفحة متاحة للعملاء فقط');
        }

        return $next($request);
    }
}
