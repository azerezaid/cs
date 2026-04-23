<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function itemsCreated(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    public function itemsUpdated(): HasMany
    {
        return $this->hasMany(Item::class, 'updated_by');
    }

    public function stocksCreated(): HasMany
    {
        return $this->hasMany(ItemStock::class, 'created_by');
    }

    public function stocksUpdated(): HasMany
    {
        return $this->hasMany(ItemStock::class, 'updated_by');
    }

    public function transactionsCreated(): HasMany
    {
        return $this->hasMany(ItemTransaction::class, 'created_by');
    }

    public function transactionsApproved(): HasMany
    {
        return $this->hasMany(ItemTransaction::class, 'approved_by');
    }
}
