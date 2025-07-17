<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Constantes pour les rôles
    const ROLE_ADMIN = 'admin';
    const ROLE_MANAGER = 'manager';
    const ROLE_TESTEUR_JUNIOR = 'testeur_junior';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Méthodes pour vérifier les rôles
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isManager(): bool
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isTesteurJunior(): bool
    {
        return $this->role === self::ROLE_TESTEUR_JUNIOR;
    }

    // Méthode pour obtenir tous les rôles disponibles
    public static function getAllRoles(): array
    {
        return [
            self::ROLE_ADMIN => 'Administrateur',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_TESTEUR_JUNIOR => 'Testeur Junior',
        ];
    }

    // Méthode pour obtenir le nom du rôle
    public function getRoleName(): string
    {
        return self::getAllRoles()[$this->role] ?? 'Inconnu';
    }

    // Relations
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_user');
    }

    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'owner_id');
    }
}