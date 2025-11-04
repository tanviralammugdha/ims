<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // ইউজার যদি কোম্পানি সিলেক্ট না করে
        if (!$request->session()->has('current_company_id')) {
            return redirect()->route('company.select'); // অথবা যেকোন route
        }

        $companyId = $request->session()->get('current_company_id');
        $company = Auth::user()->companies()->where('companies.id', $companyId)->first();

        if (!$company) {
            return redirect()->route('company.select')->with('error','Access denied');
        }

        // Tenant DB set করা runtime
        $tenantDbName = "shop_{$company->slug}_db";
        config(['database.connections.tenant.database' => $tenantDbName]);
        DB::purge('tenant');
        DB::reconnect('tenant');

        return $next($request);
    }
}
