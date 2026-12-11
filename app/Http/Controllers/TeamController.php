<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();

        return view('teams.index')->with('teams', $teams);
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'player_name' => ['required', 'string', 'max:255'],
        ]);

        $players = json_decode((string) $team->players, true);

        if (!is_array($players)) {
            $players = [];
        }

        $players[] = trim($validated['player_name']);
        $team->players = json_encode($players);
        $team->save();

        return redirect()->route('teams')
            ->with('status', 'De speler is toegevoegd aan het team.');
    }
    public function deletePlayer(string $id)
    {
        $team = Team::findOrFail($id);
        $players = json_decode((string) $team->players, true);

        dd($players);
    }

    public function leaderboard()
    {
        $topPointsTeams = Team::orderByDesc('points')
            ->take(5)
            ->get();

        $topWinsTeams = Team::orderByDesc('wins')
            ->take(5)
            ->get();

        return view('leaderbord', compact('topPointsTeams', 'topWinsTeams'));
    }
}
