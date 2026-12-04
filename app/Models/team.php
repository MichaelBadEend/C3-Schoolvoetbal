<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'players',
        'points',
        'wins',
        'in_competition'
    ];

    public function games()
    {
        return $this->hasMany(Game::class);
    }
}
