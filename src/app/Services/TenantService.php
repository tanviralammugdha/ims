<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantProvisioner
{
    public function provisionTenantDatabase(string $dbName)
    {
        // ...create database logic...

        // set tenant connection database runtime
        Config::set('database.connections.tenant.database', $dbName);
        DB::purge('tenant');
        DB::reconnect('tenant');

        // চালাও tenant-specific মাইগ্রেশন (পাথ তোমার প্রকল্প অনুযায়ী ঠিক করো)
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => '/src/database/migrations/tenant',
            '--force' => true,
        ]);

        // Optional: run seeders for tenant
        // Artisan::call('db:seed', ['--class' => 'TenantDatabaseSeeder', '--database' => 'tenant', '--force' => true]);
    }
}