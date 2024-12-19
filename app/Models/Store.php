<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'start_working_date',
        'end_working_date',
        'longitude',
        'latitude',
        'address_description',
        'commission',
    ];


    public function user() : BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
    public function mainCategory() : BelongsToMany
    {
        return $this->belongsToMany(MainCategory::class);
    }

    public function products() : HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function categories() : HasMany
    {
        return $this->hasMany(Category::class);
    }

}
