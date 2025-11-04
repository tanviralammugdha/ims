<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwitchTenantDatabase
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->shop) {
            $tenantDb = $user->shop->database_name ?? null;
            setTenantDatabase($tenantDb);
        }

        return $next($request);
    }
}
