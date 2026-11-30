<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'description',
        'funding_goal',
        'amount_raised',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'funding_goal' => 'decimal:2',
            'amount_raised' => 'decimal:2',
        ];
    }

    // Un projet appartient à un entrepreneur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Un projet peut recevoir plusieurs investissements
    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }
}
