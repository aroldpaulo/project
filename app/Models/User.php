<?php

namespace App\Models;

// ... other necessary use statements
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * These MUST match the fields your RegisterController is trying to save.
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'phone_number', // <-- Ensure this is present
        'email',
        'password',
        'role',
        'credit_balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token', // <-- Include remember_token here
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin(): bool
    {
        // Assuming 'admin' is the string value for the admin role in the 'role' column
        return $this->role === 'Admin';
    }

    /**
     * Check if the user has the 'cashier' role.
     */
    public function isCashier(): bool
    {
        // Assuming 'cashier' is the string value for the cashier role in the 'role' column
        // Note: A user with the 'admin' role might also be considered a cashier for POS operations.
        // If an Admin should NOT be allowed on the cashier panel, change this to:
        // return $this->role === 'cashier';
        
        return $this->role === 'Cashier' || $this->role === 'Admin';
    }
}