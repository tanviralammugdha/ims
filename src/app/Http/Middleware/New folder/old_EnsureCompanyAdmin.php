<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureCompanyAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        $company = $user->companies()->wherePivot('role', 'admin')->first();

        if (!$company) {
            return redirect()->route('companies.index')->with('error', 'Access denied: not a company admin.');
        }

        return $next($request);
    }
}
