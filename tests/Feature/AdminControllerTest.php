<?php

use App\Models\Game;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function competitionInput(): array
{
    return [
        'tournament_name' => 'Schoolvoetbal',
        'match_location' => 'Sportpark',
        'start_time' => '2027-02-01T09:00',
        'round_duration' => 30,
    ];
}

it('creates every unique match in scheduled rounds for an admin', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $teams = Team::factory()->count(4)->create();

    $response = $this->actingAs($admin)
        ->followingRedirects()
        ->post(route('admin.store'), competitionInput());

    $response->assertOk();
    $response->assertSeeText('De competitie en alle wedstrijden zijn aangemaakt.');
    $this->assertDatabaseCount('tournaments', 1);
    $this->assertDatabaseCount('games', 6);
    $this->assertDatabaseCount('match_tournnaments', 6);

    $tournament = Tournament::query()->firstOrFail();
    expect($tournament->name)->toBe('Schoolvoetbal');
    expect($tournament->games)->toHaveCount(6);

    $games = Game::query()->orderBy('match_round')->get();
    $pairs = $games
        ->map(fn (Game $game) => collect([$game->team_1_id, $game->team_2_id])->sort()->values()->all())
        ->all();

    expect($pairs)->toEqualCanonicalizing([
        [$teams[0]->id, $teams[1]->id],
        [$teams[0]->id, $teams[2]->id],
        [$teams[0]->id, $teams[3]->id],
        [$teams[1]->id, $teams[2]->id],
        [$teams[1]->id, $teams[3]->id],
        [$teams[2]->id, $teams[3]->id],
    ]);

    expect($games->pluck('match_round')->unique()->sort()->values()->all())->toBe([1, 2, 3]);
    expect($games->first()->match_time->toDateTimeString())->toBe('2027-02-01 09:00:00');
    expect($games->last()->match_time->toDateTimeString())->toBe('2027-02-01 10:00:00');
    expect($games->every(fn (Game $game) => $game->match_location === 'Sportpark'
        && $game->score_team_1 === 0
        && $game->score_team_2 === 0))->toBeTrue();
});

it('schedules all pairings when the competition has an odd number of teams', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    Team::factory()->count(3)->create();

    $this->actingAs($admin)
        ->post(route('admin.store'), competitionInput())
        ->assertRedirect(route('admin.index'));

    $games = Game::query()->get();

    $this->assertDatabaseCount('games', 3);
    expect($games->pluck('match_round')->unique())->toHaveCount(3);
    expect($games->flatMap(fn (Game $game) => [$game->team_1_id, $game->team_2_id])
        ->countBy()
        ->values()
        ->unique()
        ->all())->toEqualCanonicalizing([2]);
});

it('creates no tournament when fewer than two teams exist', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    Team::factory()->create();

    $response = $this->actingAs($admin)
        ->from(route('admin.create'))
        ->post(route('admin.store'), competitionInput());

    $response->assertRedirect(route('admin.create'));
    $response->assertSessionHasErrors('teams');
    $this->assertDatabaseCount('tournaments', 0);
    $this->assertDatabaseCount('games', 0);
});

it('requires tournament and schedule details before creating a competition', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = $this->actingAs($admin)
        ->post(route('admin.store'), []);

    $response->assertSessionHasErrors([
        'tournament_name',
        'match_location',
        'start_time',
        'round_duration',
    ]);
    $this->assertDatabaseCount('tournaments', 0);
    $this->assertDatabaseCount('games', 0);
});

it('forbids users who are not admins from creating a competition', function () {
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)
        ->post(route('admin.store'), competitionInput())
        ->assertForbidden();
});

it('redirects guests to login before creating a competition', function () {
    $this->post(route('admin.store'), competitionInput())
        ->assertRedirect('/login');
});

it('shows competitions with their scheduled matches and teams', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $teamOne = Team::factory()->create(['name' => 'Blue Tigers']);
    $teamTwo = Team::factory()->create(['name' => 'Red Wolves']);
    $tournament = Tournament::factory()->create([
        'name' => 'Blok C',
    ]);
    $game = Game::factory()->create([
        'match_location' => 'Sportpark',
        'match_time' => '2027-02-01 09:00:00',
        'match_round' => 1,
        'team_1_id' => $teamOne->id,
        'team_2_id' => $teamTwo->id,
        'score_team_1' => 0,
        'score_team_2' => 0,
    ]);
    $tournament->games()->attach($game);

    $response = $this->actingAs($admin)->get(route('admin.index'));

    $response->assertOk();
    $response->assertViewIs('Admin.index');
    $response->assertSeeText('Blok C');
    $response->assertSeeText('Blue Tigers');
    $response->assertSeeText('Red Wolves');
    $response->assertSeeText('Sportpark');
    $response->assertSeeText('01-02-2027 09:00');
});

it('deletes a competition and its exclusive matches while keeping shared matches', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $tournament = Tournament::factory()->create();
    $otherTournament = Tournament::factory()->create();
    $exclusiveGame = Game::factory()->create();
    $sharedGame = Game::factory()->create();

    $tournament->games()->attach([$exclusiveGame->id, $sharedGame->id]);
    $otherTournament->games()->attach($sharedGame->id);

    $response = $this->actingAs($admin)
        ->delete(route('admin.destroy', $tournament));

    $response->assertRedirect(route('admin.index'));
    $response->assertSessionHas('status', 'De competitie is verwijderd.');
    $this->assertDatabaseMissing('tournaments', ['id' => $tournament->id]);
    $this->assertDatabaseMissing('games', ['id' => $exclusiveGame->id]);
    $this->assertDatabaseHas('games', ['id' => $sharedGame->id]);
    $this->assertDatabaseMissing('match_tournnaments', [
        'tournament_id' => $tournament->id,
    ]);
    $this->assertDatabaseHas('match_tournnaments', [
        'tournament_id' => $otherTournament->id,
        'match_id' => $sharedGame->id,
    ]);
});

it('forbids non-admin users from deleting a competition', function () {
    $user = User::factory()->create(['is_admin' => false]);
    $tournament = Tournament::factory()->create();

    $this->actingAs($user)
        ->delete(route('admin.destroy', $tournament))
        ->assertForbidden();

    $this->assertDatabaseHas('tournaments', ['id' => $tournament->id]);
});
