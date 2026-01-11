<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = [
        'name',
        'type',
        'price',
        'stock'
    ];

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
