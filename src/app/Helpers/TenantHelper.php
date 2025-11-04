<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

if (!function_exists('setTenantDatabase')) {
    function setTenantDatabase($databaseName)
    {
        if (!$databaseName) return;

        Config::set('database.connections.tenant.database', $databaseName);
        DB::purge('tenant');
        DB::reconnect('tenant');
    }
}
