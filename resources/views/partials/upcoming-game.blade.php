@if ($game)
    <div class="gameDetails">
        <h2>Ronde {{ $game->match_round }}</h2>
    </div>

    <div class="gameTable upcomingMatch">
        <table>
            <thead>
                <tr>
                    <th>{{ $game->teamOne->name }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse (json_decode((string) $game->teamOne->players, true) ?? [] as $player)
                    <tr><td>{{ $player }}</td></tr>
                @empty
                    <tr><td>Geen spelers bekend.</td></tr>
                @endforelse
            </tbody>
        </table>

        <span>vs</span>

        <table>
            <thead>
                <tr>
                    <th>{{ $game->teamTwo->name }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse (json_decode((string) $game->teamTwo->players, true) ?? [] as $player)
                    <tr><td>{{ $player }}</td></tr>
                @empty
                    <tr><td>Geen spelers bekend.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="gameDetails">
        <p>{{ $game->match_time->format('d-m-Y H:i') }} - {{ $game->match_location }}</p>
    </div>
@else
    <p>Er zijn momenteel geen komende wedstrijden.</p>
@endif
