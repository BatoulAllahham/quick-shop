<?php

namespace App\Models;

use App\Enums\Roles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'birth_date',
        'password',
        'image',
        'fcm_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'role' => Roles::class,
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'user_id'); // This should reference the correct foreign key
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id'); // Specify the foreign key
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(FavouriteProduct::class, 'user_id'); // Specify the foreign key
    }

    public function getNameAttribute(): string
    {
        if ($this->attributes['first_name'])
            return $this->attributes['first_name'];
        elseif ($this->attributes['name'])
            return $this->attributes['name'];
        return "";
    }
}
