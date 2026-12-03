<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_ADMIN_KEUANGAN = 'admin_keuangan';
    public const ROLE_PENJUAL = 'penjual';
    public const ROLE_PEMBELI = 'pembeli';
    public const ROLE_USER = 'user';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_ADMIN_KEUANGAN,
        self::ROLE_PENJUAL,
        self::ROLE_PEMBELI,
        self::ROLE_USER,
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_photo',
        'is_active',
        'latitude',
        'longitude',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ========================================
    // CEK ROLE
    // ========================================

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isAdminKeuangan(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN_KEUANGAN);
    }

    public function isPenjual(): bool
    {
        return $this->hasRole(self::ROLE_PENJUAL);
    }

    public function isUser(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_USER,
            self::ROLE_PEMBELI,
        ]);
    }

    // ========================================
    // DASHBOARD BERDASARKAN ROLE
    // ========================================

    public function dashboardRoute(): string
    {
        return match (true) {
            $this->isAdmin() => 'admin.dashboard',

            $this->isAdminKeuangan() => 'admin-keuangan.dashboard',

            $this->isPenjual() => 'penjual.dashboard',

            $this->isUser() => 'user.dashboard',

            default => 'user.dashboard',
        };
    }

    // koordinator Map 
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (! $this->profile_photo) {
            return null;
        }

        if (filter_var($this->profile_photo, FILTER_VALIDATE_URL)) {
            return $this->profile_photo;
        }

        try {
            return Storage::disk('supabase')->url($this->profile_photo);
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Koordinat perkiraan (dibulatkan ±1 km) untuk ditampilkan ke user lain
    public function getApproxLocationAttribute(): ?array
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }

        return [
            'lat' => round((float) $this->latitude, 2),
            'lng' => round((float) $this->longitude, 2),
        ];
    }
}