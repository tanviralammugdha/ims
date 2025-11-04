<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // ধরো users টেবিলে 'is_admin' কলাম আছে
        if (!$user->is_admin) {
            abort(403, 'Access Denied. Only company admins can access this page.');
        }

        return $next($request);
    }
}
