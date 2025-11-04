<?php

namespace App\Models\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

/**
 * Trait to dynamically set the database name for the 'tenant' connection.
 * This is typically applied to a TenantBaseModel.
 */
trait ConnectsToTenant
{
    /**
     * Set the tenant connection dynamically using the session value.
     *
     * @return bool True if connection is successfully set, false otherwise.
     */
    public static function setTenantConnection()
    {
        $tenantDb = Session::get('tenant_database');
        if (!$tenantDb) {
            // No tenant DB name in session means no shop is selected
            return false;
        }

        try {
            // Set the configuration for the 'tenant' connection
            config(['database.connections.tenant.database' => $tenantDb]);
            
            // Re-establish the connection to use the new database name
            DB::purge('tenant');
            DB::reconnect('tenant');
            
            return true;
        } catch (\Exception $e) {
            // Log connection error
            Log::error("Tenant connection failed: " . $e->getMessage());
            return false;
        }
    }
}
