<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tournaments = Tournament::query()
            ->with([
                'games' => fn (BelongsToMany $query) => $query
                    ->with(['teamOne', 'teamTwo'])
                    ->orderBy('match_round')
                    ->orderBy('match_time'),
            ])
            ->latest()
            ->get();

        return view('Admin.index', compact('tournaments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tournament_name' => ['required', 'string', 'max:255'],
            'match_location' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date'],
            'round_duration' => ['required', 'integer', 'min:1', 'max:240'],
        ]);

        $teams = Team::query()->get(['id']);

        if ($teams->count() < 2) {
            return back()->withErrors([
                'teams' => 'Er moeten minimaal twee teams zijn om een competitie te genereren.',
            ]);
        }

        DB::transaction(function () use ($validated, $teams): void {
            $tournament = Tournament::query()->create([
                'name' => $validated['tournament_name'],
            ]);

            $roundTeams = $teams->all();

            if (count($roundTeams) % 2 !== 0) {
                $roundTeams[] = null;
            }

            $participantCount = count($roundTeams);
            $roundCount = $participantCount - 1;
            $gamesPerRound = intdiv($participantCount, 2);
            $rotatingTeams = $roundTeams;
            $startTime = Carbon::parse($validated['start_time']);

            for ($round = 1; $round <= $roundCount; $round++) {
                for ($matchIndex = 0; $matchIndex < $gamesPerRound; $matchIndex++) {
                    $teamOne = $rotatingTeams[$matchIndex];
                    $teamTwo = $rotatingTeams[$participantCount - 1 - $matchIndex];

                    if ($teamOne === null || $teamTwo === null) {
                        continue;
                    }

                    $game = Game::query()->create([
                        'match_location' => $validated['match_location'],
                        'match_time' => $startTime
                            ->copy()
                            ->addMinutes(($round - 1) * (int) $validated['round_duration'])
                            ->toDateTimeString(),
                        'match_round' => $round,
                        'team_1_id' => $teamOne->id,
                        'team_2_id' => $teamTwo->id,
                        'score_team_1' => 0,
                        'score_team_2' => 0,
                    ]);

                    $tournament->games()->attach($game);
                }

                $fixedTeam = $rotatingTeams[0];
                $teamsToRotate = array_slice($rotatingTeams, 1);
                $lastTeam = array_pop($teamsToRotate);
                array_unshift($teamsToRotate, $lastTeam);
                $rotatingTeams = array_merge([$fixedTeam], $teamsToRotate);
            }
        });

        return redirect()->route('admin.index')
            ->with('status', 'De competitie en alle wedstrijden zijn aangemaakt.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        DB::transaction(function () use ($id): void {
            $tournament = Tournament::query()->findOrFail($id);
            $gameIds = $tournament->games()->pluck('games.id');

            $tournament->games()->detach();

            Game::query()
                ->whereKey($gameIds)
                ->whereDoesntHave('tournaments')
                ->delete();

            $tournament->delete();
        });

        return redirect()->route('admin.index')
            ->with('status', 'De competitie is verwijderd.');
    }
}
