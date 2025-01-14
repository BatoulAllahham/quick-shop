<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    protected $fillable = [
        'store_id', 'category_id', 'name', 'description', 'image', 'is_show',
    ];
    protected $casts = [
        'is_show' => 'boolean',
    ];

    public $translatable = [
        'name', 'description',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(ProductOption::class, 'product_id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(FavouriteProduct::class, 'product_id');
    }


    public function getImageAttribute()
    {
        return config('app.url') . Storage::url($this->attributes['image']);
    }

}
