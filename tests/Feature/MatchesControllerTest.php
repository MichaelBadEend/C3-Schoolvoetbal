<?php

use App\Models\Game;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('shows only the next game on home and all future games on the coming games page', function () {
    $this->travelTo(Carbon::parse('2026-12-15 12:00:00'), function () {
        $pastTeamOne = Team::factory()->create(['name' => 'Past Red']);
        $pastTeamTwo = Team::factory()->create(['name' => 'Past Blue']);
        $upcomingTeamOne = Team::factory()->create([
            'name' => 'Upcoming Red',
            'players' => json_encode(['Red Player']),
        ]);
        $upcomingTeamTwo = Team::factory()->create([
            'name' => 'Upcoming Blue',
            'players' => json_encode(['Blue Player']),
        ]);
        $laterTeamOne = Team::factory()->create(['name' => 'Later Red']);
        $laterTeamTwo = Team::factory()->create(['name' => 'Later Blue']);

        Game::factory()->create([
            'team_1_id' => $pastTeamOne->id,
            'team_2_id' => $pastTeamTwo->id,
            'match_time' => '2026-12-15 11:00:00',
        ]);
        Game::factory()->create([
            'team_1_id' => $upcomingTeamOne->id,
            'team_2_id' => $upcomingTeamTwo->id,
            'match_round' => 2,
            'match_location' => 'Sportpark',
            'match_time' => '2026-12-15 13:00:00',
        ]);
        Game::factory()->create([
            'team_1_id' => $laterTeamOne->id,
            'team_2_id' => $laterTeamTwo->id,
            'match_time' => '2026-12-15 14:00:00',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeText('Upcoming Red')
            ->assertSeeText('Upcoming Blue')
            ->assertSeeText('Red Player')
            ->assertSeeText('Blue Player')
            ->assertDontSee('Later Red');

        $this->get('/comingGames')
            ->assertOk()
            ->assertSeeText('Upcoming Red')
            ->assertSeeText('Upcoming Blue')
            ->assertSeeText('Red Player')
            ->assertSeeText('Blue Player')
            ->assertSeeText('15-12-2026 13:00')
            ->assertSeeText('Later Red')
            ->assertSeeText('Later Blue')
            ->assertSeeText('15-12-2026 14:00')
            ->assertSeeText('Sportpark')
            ->assertDontSee('Past Red')
            ->assertDontSee('Past Blue');
    });
});

it('shows a message when there are no upcoming games', function () {
    $this->travelTo(Carbon::parse('2026-12-15 12:00:00'), function () {
        Game::factory()->create([
            'match_time' => '2026-12-15 11:00:00',
        ]);

        $this->get('/comingGames')
            ->assertOk()
            ->assertSeeText('Er zijn momenteel geen komende wedstrijden.');
    });
});
