<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

final class User extends Authenticatable
{
    public const BUYER = 'purchasing';
    public const SUPPLIER = 'supplier';

    protected $fillable = ['name', 'email', 'role', 'password', 'activation_hash', 'activation_expires_at'];
    protected $hidden = ['password', 'activation_hash'];
    protected $casts = ['activation_expires_at' => 'datetime', 'password' => 'hashed'];

    public function isBuyer(): bool
    {
        return $this->role === self::BUYER;
    }
}
