<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class MainCategory extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
    ];

    public $translatable = [
        'name'
    ];

    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(Store::class, 'store_main_categories');
    }
}
