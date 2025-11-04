<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends TenantBaseModel 
{
    use HasFactory;
    
    protected $fillable = [
        'item_id', 
        'user_id', 
        'quantity_sold', 
        'total_price'
    ];
    
   
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
