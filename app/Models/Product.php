<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'category_id',
        'is_shown',
    ];


    public function store() : BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function category() : BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

}
