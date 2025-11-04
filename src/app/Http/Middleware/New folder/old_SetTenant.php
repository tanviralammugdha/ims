<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SetTenant
{
    public function handle(Request $request, Closure $next)
    {
        $shopId = session('shop_id'); // Retrieve the selected shop ID from the session

        if ($shopId) {
            // Fetch tenant database details from the main database
            $shop = DB::table('shops')->where('id', $shopId)->first();

            if ($shop) {
                // Dynamically set the tenant database connection
                config([
                    'database.connections.tenant' => [
                        'driver' => 'mysql',
                        'host' => $shop->db_host,
                        'port' => $shop->db_port,
                        'database' => $shop->db_name,
                        'username' => $shop->db_username,
                        'password' => $shop->db_password,
                        'charset' => 'utf8mb4',
                        'collation' => 'utf8mb4_unicode_ci',
                        'prefix' => '',
                        'strict' => true,
                        'engine' => null,
                    ],
                ]);

                // Set the default connection to tenant
                DB::setDefaultConnection('tenant');
            }
        }

        return $next($request);
    }
}
