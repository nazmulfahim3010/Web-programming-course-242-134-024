<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\RoutesNotifications;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    // RoutesNotifications supplies notify() for the password-reset mail. The full Notifiable
    // trait is not used because our own `notifications` relation (custom table) replaces it.
    use HasFactory, RoutesNotifications;

    public const ROLE_FARMER = 'farmer';
    public const ROLE_BUYER = 'buyer';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'division', 'district',
        'address', 'business_name', 'bio', 'profile_photo', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isFarmer(): bool
    {
        return $this->role === self::ROLE_FARMER;
    }

    public function isBuyer(): bool
    {
        return $this->role === self::ROLE_BUYER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_FARMER => route('farmer.dashboard'),
            self::ROLE_ADMIN => route('admin.dashboard'),
            default => route('buyer.dashboard'),
        };
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    public function purchaseRequests(): HasMany
    {
        return $this->hasMany(PurchaseRequest::class, 'buyer_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class)->latest();
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function unreadNotificationCount(): int
    {
        return $this->notifications()->whereNull('read_at')->count();
    }
}
