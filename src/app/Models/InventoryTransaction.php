<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'type', // in / out
        'note',
    ];

    // 🔑 Force tenant DB connection
    protected $connection = 'tenant';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
