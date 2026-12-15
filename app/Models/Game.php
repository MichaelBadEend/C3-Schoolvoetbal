<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'match_location',
    'match_time',
    'match_round',
    'team_1_id',
    'team_2_id',
    'score_team_1',
    'score_team_2',
])]
class Game extends Model
{
    use HasFactory;

    public function tournaments(): BelongsToMany
    {
        return $this->belongsToMany(Tournament::class, 'match_tournnaments', 'match_id', 'tournament_id')
            ->withTimestamps();
    }

    public function teamOne(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_1_id');
    }

    public function teamTwo(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_2_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    protected function casts(): array
    {
        return [
            'match_time' => 'datetime',
        ];
    }
}
