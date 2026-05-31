<?php

namespace App\Models;

use App\Models\Concerns\HasActivityLogs;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasActivityLogs, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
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
            'permissions' => 'array',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($permission, $this->permissions ?? []);
    }

    public static function allPermissions(): array
    {
        return [
            'settings.view' => 'View Settings',
            'settings.delete' => 'Delete Settings',
            'activity_logs.view' => 'View Activity Logs',
            'activity_logs.delete' => 'Delete Activity Logs',
            'login_logs.view' => 'View Login Logs',
            'login_logs.delete' => 'Delete Login Logs',
            'visitors.view' => 'View Visitors',
            'visitors.delete' => 'Delete Visitors',
            'users.manage' => 'Manage Users',
        ];
    }

    public function loginLogs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LoginLog::class);
    }

    public function lastLogin(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(LoginLog::class)->latestOfMany('login_at');
    }

    public function getExcludedActivityLogFields(): array
    {
        return ['password', 'remember_token'];
    }
}
