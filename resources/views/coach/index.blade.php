<x-layouts.base>
    <div class="wrapper">
        <h1>Teams beheren</h1>

        <a href="{{route('coach.create')}}">Team maken</a>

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
                                    {{-- <th>Verwijderen</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (json_decode($team->players,) ?? [] as $player)
                                    <tr>
                                        <td>{{ $player }}</td>
                                        {{-- <td>
                                            <form action="{{ route('teams.deletePlayer', $team->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="submit" value="Verwijderen">
                                            </form>
                                        </td> --}}
                                    </tr>
                                @endforeach
                                <tr class="addPlayerButton">
                                    <td>
                                        <a href="{{route('teams.edit', $team)}}">Speler toevoegen</a>
                                        <form action="{{ route('coach.destroy', $team->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="submit" value="Team verwijderen">
                                        </form>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.base>
