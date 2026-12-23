<?php

namespace App;

use App\ProductType;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function product_type()
    {
        return $this->belongsTo(ProductType::class);
    }
}
