<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use App\Models\CompanyUser;
use App\Models\Company;

class TenantMiddleware
{
    public function handle($request, Closure $next)
    {
        $userId = auth()->id();

        // check session selected_shop_id
        if (Session::has('selected_shop_id')) {
            $companyId = Session::get('selected_shop_id');
            $company = Company::find($companyId);

            if ($company) {
                // set tenant DB dynamically
                Config::set('database.connections.tenant.database', $company->db_name);
                DB::purge('tenant');
                DB::reconnect('tenant');
            }
        } else {
            // fallback: auto select first approved company
            $companyUser = CompanyUser::where('user_id', $userId)
                ->where('status', 'approved')
                ->first();

            if ($companyUser) {
                $company = $companyUser->company;

                Session::put([
                    'selected_shop_id' => $company->id,
                    'selected_shop_name' => $company->name,
                    'tenant_database' => $company->db_name,
                ]);

                Config::set('database.connections.tenant.database', $company->db_name);
                DB::purge('tenant');
                DB::reconnect('tenant');
            }
        }

        return $next($request);
    }
}
