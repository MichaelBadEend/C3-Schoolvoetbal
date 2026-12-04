<x-layouts.base>
    <div class="wrapper">
        <h1>Welkom</h1>
        <h2>Alle teams</h2>


        @foreach ($teams as $team)
        <div class="gameTable">
            <table>
                <thead>
                    <tr>
                        <th>{{$team->name}}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (json_decode($team->players) as $player)
                        <tr><td>{{$player}}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
    </div>

</x-layouts.base>
