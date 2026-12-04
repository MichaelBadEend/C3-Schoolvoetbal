<x-layouts.base>
    <div class="wrapper">
        <h1>Leaderboard</h1>

        <div class="gameTable leaderboardTables">
            <div class="leaderboardTable">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Top teams op punten</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topPointsTeams as $index => $team)
                            <tr>
                                <td>{{$index + 1}}. {{$team->name}}</td>
                                <td>{{$team->points}} punten</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Geen teams gevonden.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="leaderboardTable">
                <table>
                    <thead>
                        <tr>
                            <th colspan="2">Top teams op wins</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topWinsTeams as $index => $team)
                            <tr>
                                <td>{{$index + 1}}. {{$team->name}}</td>
                                <td>{{$team->wins}} wins</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2">Geen teams gevonden.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.base>

