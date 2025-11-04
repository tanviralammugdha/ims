<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'cost_price', 'price'];

    public function stock() {
        return $this->hasOne(Stock::class);
    }

    public function transactions() {
        return $this->hasMany(InventoryTransaction::class);
    }
}
