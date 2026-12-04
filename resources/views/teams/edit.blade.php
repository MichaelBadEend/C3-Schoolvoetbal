<x-layouts.base>
    <div class="wrapper">
        <div class="editplayer">
            @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <h2>Speler toevoegen aan {{ $team->name }}</h2>
            <form action="{{ route('teams.update', $team) }}" method="POST">
                @csrf
                @method('PUT')

                <label for="player_name">Naam speler:</label>
                <input type="text" id="player_name" name="player_name" required maxlength="255">

                <input type="submit" value="Speler toevoegen">
            </form>
        </div>

    </div>

</x-layouts.base>
