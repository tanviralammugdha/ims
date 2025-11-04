<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Represents an item in the tenant-specific inventory database.
 * This model automatically connects to the correct tenant database.
 */
class Item extends TenantBaseModel 
{
    use HasFactory;
    
    protected $fillable = [
        'name', 
        'description', 
        'unit_price', 
        'stock_quantity',
        'image_path'
    ];
    
    
}