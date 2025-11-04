<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\ConnectsToTenant; 
use Illuminate\Support\Facades\DB;    
use Illuminate\Support\Facades\Session; 

/**
 * Base Model for all Tenant-specific data models.
 * It automatically uses the 'tenant' connection and configures it dynamically.
 */
abstract class TenantBaseModel extends Model
{
    use ConnectsToTenant;

    /**
     * The connection name for the model.
     * This forces all extending models to use the 'tenant' connection.
     * @var string
     */
    protected $connection = 'tenant';

  
    protected static function booted()
    {
        static::setTenantConnection(); 
    }
    
    /**
     * Constructor for the model.
     * Ensures the tenant connection is set when instantiating manually.
     */
    public function __construct(array $attributes = [])
    {
        static::setTenantConnection();
        parent::__construct($attributes);
    }
  

    /**
     * Forcibly forgets the current tenant connection and clears session data.
     * Used typically when a shop is rejected or access is revoked.
     * * @return bool
     */
    public static function forgetTenantConnection(): bool
    {
        $tenantDb = Session::get('tenant_database');
        
        if ($tenantDb) {
            Session::forget(['selected_shop_id', 'selected_shop_name', 'tenant_database']);
            
       
            DB::purge('tenant'); 
            
            return true;
        }
        return false;
    }
}