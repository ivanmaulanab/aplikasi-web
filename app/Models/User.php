<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = [
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen',
        'staf' => 'Staf Kampus',
        'peminjam' => 'Peminjam',
        'admin' => 'Admin / Pengelola',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'roles',
        'nim',
        'prodi',
        'fakultas',
        'no_telp',
        'status_akun',
        'avatar',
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
            'roles' => 'array',
        ];
    }

    /**
     * Get the roles assigned to this account (compatibility with API/legacy JSON roles).
     *
     * @return array<int, string>
     */
    public function availableRoles(): array
    {
        if (is_array($this->roles) && $this->roles !== []) {
            return $this->roles;
        }

        return $this->role === 'admin' ? ['user', 'admin'] : ['user'];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin'
            || (is_array($this->roles) && in_array('admin', $this->roles, true));
    }

    public function hasRole(string ...$roles): bool
    {
        if (in_array($this->role, $roles, true)) {
            return true;
        }

        if (in_array('peminjam', $roles, true) && in_array($this->role, ['mahasiswa', 'dosen', 'staf', 'user'], true)) {
            return true;
        }

        foreach ($this->availableRoles() as $assignedRole) {
            if (in_array($assignedRole, $roles, true)) {
                return true;
            }
        }

        return false;
    }

    public function roleLabel(): string
    {
        if ($this->isAdmin()) {
            return self::ROLES['admin'];
        }

        return self::ROLES[$this->role] ?? 'Mahasiswa / Peminjam';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}
