<x-layouts.base>
    <div class="wrapper">
        <div class="login">
            <h2>Maak competitie</h2>

            <form action="{{route('admin.store')}}" method="POST">
                @csrf

                @if ($errors->any())
                    <div role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <p role="status">{{ session('status') }}</p>
                @endif

                <div class="formgroup">
                    <label for="tournament_name">Competitienaam</label>
                    <input id="tournament_name" name="tournament_name" type="text" maxlength="255" value="{{ old('tournament_name') }}" required>
                </div>

                <div class="formgroup">
                    <label for="match_location">Wedstrijdlocatie</label>
                    <input id="match_location" name="match_location" type="text" maxlength="255" value="{{ old('match_location') }}" required>
                </div>

                <div class="formgroup">
                    <label for="start_time">Starttijd eerste ronde</label>
                    <input id="start_time" name="start_time" type="datetime-local" value="{{ old('start_time') }}" required>
                </div>

                <div class="formgroup">
                    <label for="round_duration">Tijdsduur per ronde (minuten)</label>
                    <input id="round_duration" name="round_duration" type="number" min="1" max="240" value="{{ old('round_duration', 30) }}" required>
                </div>

                <div class="submit">
                    <div class="form-group">
                        <input type="submit" value="Creëer">
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.base>
