<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class MatchesController extends Controller
{
    public function index(): View
    {
        return view('comingGames', [
            'games' => $this->upcomingGamesQuery()->get(),
        ]);
    }

    public function home(): View
    {
        return view('home', [
            'game' => $this->firstUpcomingGame(),
        ]);
    }

    private function firstUpcomingGame(): ?Game
    {
        return $this->upcomingGamesQuery()->first();
    }

    private function upcomingGamesQuery(): Builder
    {
        return Game::query()
            ->with(['teamOne', 'teamTwo'])
            ->where('match_time', '>=', now())
            ->orderBy('match_time');
    }
}
