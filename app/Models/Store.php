<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'start_working_date',
        'end_working_date',
        'longitude',
        'latitude',
        'commission',
    ];

    public function mainCategory() : BelongsToMany
    {
        return $this->belongsToMany(MainCategory::class);
    }

//    public function products()
//    {
//        return $this->hasMany(Product::class);
//    }

    public function categories() : HasMany
    {
        return $this->hasMany(Category::class);
    }

}
