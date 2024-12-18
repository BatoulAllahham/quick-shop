<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class MainCategory extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'id',
        'name',
    ];

    public $translatable = [
        'name'
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }
}
