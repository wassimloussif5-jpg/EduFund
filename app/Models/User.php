<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Champs autorisés à être enregistrés
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    // Champs cachés
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Conversion automatique des types
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Projets créés par l'utilisateur
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    // Investissements effectués par l'utilisateur
    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    // Propositions envoyées par l'utilisateur
    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }
}
