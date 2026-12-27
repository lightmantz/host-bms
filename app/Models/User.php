<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = ['name', 'email', 'password', 'is_active', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'is_active'         => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['Super Admin', 'Admin']);
    }

    public function isAccountant(): bool
    {
        return $this->hasRole('Accountant');
    }

    public function isTechnician(): bool
    {
        return $this->hasRole('Technical Officer');
    }

    /**
     * Whether this user can see a given sidebar section.
     * Used as a convenience helper — the actual link-level check is done with @can.
     */
    public function canSeeSection(string $section): bool
    {
        return match ($section) {
            'business'   => $this->hasAnyRole(['Super Admin', 'Admin', 'Accountant', 'Technical Officer']),
            'finance'    => $this->hasAnyRole(['Super Admin', 'Admin', 'Accountant']),
            'operations' => $this->hasAnyRole(['Super Admin', 'Admin', 'Technical Officer']),
            'system'     => $this->hasAnyRole(['Super Admin', 'Admin', 'Accountant']),
            default      => true,
        };
    }
}