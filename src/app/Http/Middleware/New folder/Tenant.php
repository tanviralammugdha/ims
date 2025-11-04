<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use App\Models\Company;

class Tenant
{
    public function handle(Request $request, Closure $next)
    {
        if ($shopId = session('selected_shop_id')) {
            $shop = Company::find($shopId);

            if ($shop && $shop->db_name) {
                // tenant DB connection update
                Config::set('database.connections.tenant.database', $shop->db_name);
                DB::purge('tenant');
                DB::reconnect('tenant');
            }
        }

        return $next($request);
    }
}
