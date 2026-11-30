<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Investment extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    // Un investissement appartient à un investisseur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Un investissement concerne un projet
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
