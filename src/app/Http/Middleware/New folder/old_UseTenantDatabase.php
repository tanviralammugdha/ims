<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Company;

class UseTenantDatabase
{
    public function handle(Request $request, Closure $next)
    {
        if (session('selected_shop_id')) {
            $company = Company::find(session('selected_shop_id'));
            if ($company && $company->db_name) {
                config(['database.connections.tenant' => [
                    'driver' => 'mysql',
                    'host' => $company->db_host ?? env('DB_HOST','127.0.0.1'),
                    'port' => $company->db_port ?? env('DB_PORT','3306'),
                    'database' => $company->db_name,
                    'username' => $company->db_username ?? env('DB_USERNAME'),
                    'password' => $company->db_password ?? env('DB_PASSWORD'),
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                    'strict' => true,
                ]]);

                DB::purge('tenant');
                DB::reconnect('tenant');
            }
        }

        return $next($request);
    }
}