<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function mainCategory()
    {
        return $this->belongsToMany(MainCategory::class);
    }

//    public function products()
//    {
//        return $this->hasMany(Product::class);
//    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

}
