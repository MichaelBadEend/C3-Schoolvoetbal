<x-layouts.base>
    <div class="wrapper">
        <h2>Alle teams</h2>

        @if (session('status'))
            <p>{{ session('status') }}</p>
        @endif

        <div class="gameTable">
            <div class="allTeam">
                @foreach ($teams as $team)
                    <div class="team">
                        <table>
                            <thead>
                                <tr>
                                    <th>{{ $team->name }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (json_decode($team->players,) ?? [] as $player)
                                    <tr><td>{{ $player }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                        <a href="{{ route('teams.edit', $team) }}">Speler toevoegen</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</x-layouts.base>
