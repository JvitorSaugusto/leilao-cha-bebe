<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function $fillabe(): array
    {
        return [
            'name' => 'string',
            'email' => 'string',
            'avatar_seed' => 'string', 
                    
        ];
    }

    protected function $hidden(): array
    {
        return [
            'password',
            'remember_token',
        ];
    }


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'decimal:2',
            'is_admin' => 'boolean',
        ];
    }

    public function Bid() HasMany
    {
        return $this->hasMany(Bid::class);
    }

    public function UserGift() HasMany
    {
        return $this->hasMany(UserGift::class);
    }

    public function WonPrize() HasMany
    {
        return $this->hasMany(Prize::class, 'winner_id');
    }

}