<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CartItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'cart_id',
        'product_id',
        'product_option_id',
        'quantity',
    ];

    public function cart() : BelongsTo
    {
        return  $this->belongsTo(Cart::class,'cart_id');
    }

    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    public function productOption() : BelongsTo
    {
        return $this->belongsTo(ProductOption::class,'product_option_id');
    }
}
