<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Store extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $fillable = [
        'user_id',
        'company_name',
        'start_working_date',
        'end_working_date',
        'latitude',
        'longitude',
        'address_description',
        'commission',
    ];

    public $translatable = [
        'company_name'
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id'); // Ensure the correct foreign key is referenced
    }
    public function mainCategories() : BelongsToMany
    {
        return $this->belongsToMany(MainCategory::class, 'store_main_categories');
    }

    public function categories() : HasMany
    {
        return $this->hasMany(Category::class, 'store_id');
    }

    public function products() : HasMany
    {
        return $this->hasMany(Product::class, 'store_id');
    }

    public function getMainCategoriesStringAttribute()
    {
        return implode('| ', $this->mainCategories->pluck('name')->toArray());
    }
}
