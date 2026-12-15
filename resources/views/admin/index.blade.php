<x-layouts.base>
    <div class="wrapper">
        <h2>Competities</h2>
        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif
        <a href="{{route('admin.create')}}">Maak competitie</a>

        @forelse ($tournaments as $tournament)
            <section>
                <h3>{{ $tournament->name }}</h3>

                <form action="{{ route('admin.destroy', $tournament) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze competitie wilt verwijderen? Wedstrijden die niet met andere competities gedeeld zijn worden ook verwijderd.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Verwijder competitie</button>
                </form>

                @if ($tournament->games->isNotEmpty())
                    <div class="gameTable competitionTable">
                        <table>
                            <thead>
                                <tr>
                                    <th>Ronde</th>
                                    <th>Tijd</th>
                                    <th>Locatie</th>
                                    <th>Team 1</th>
                                    <th>Score</th>
                                    <th>Team 2</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tournament->games as $game)
                                    <tr>
                                        <td>{{ $game->match_round }}</td>
                                        <td class="competitionTable__noWrap">{{ $game->match_time->format('d-m-Y H:i') }}</td>
                                        <td class="competitionTable__noWrap">{{ $game->match_location }}</td>
                                        <td>{{ $game->teamOne->name }}</td>
                                        <td class="competitionTable__noWrap">{{ $game->score_team_1 }} - {{ $game->score_team_2 }}</td>
                                        <td>{{ $game->teamTwo->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>Deze competitie heeft nog geen wedstrijden.</p>
                @endif
            </section>
        @empty
            <p>Er zijn nog geen competities aangemaakt.</p>
        @endforelse
    </div>
</x-layouts.base>
