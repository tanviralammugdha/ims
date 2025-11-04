<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ShopMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if a shop is selected in the session
        if (!session()->has('selected_shop_id')) {
            return redirect()->route('dashboard')
                ->withErrors('Please select a shop first.');
        }

        // Continue request
        return $next($request);
    }
}
