<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schoolvoetbal</title>
    <link rel="stylesheet" href="{{ asset ('css/style.css') }}">
</head>
<body>
    <x-header />
    <main>
        <div class="flexbox">
            <div class="sidebar">
                <nav>
                    <a href="/">Home</a>
                    <a href="{{ route('teams') }}">Alle teams</a>
                    <a href="/comingGames">Komende wedstrijden</a>
                    <a href="leaderbord">Leaderbord</a>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{route('admin.index')}}">Maak competitie</a>
                        @endif
                        @if(auth()->user()->is_coach || auth()->user()->is_admin)
                            <a href="/coach">Beheer teams</a>
                        @endif
                    @endauth
                </nav>
            </div>
            {{ $slot }}
        </div>

    </main>
</body>
</html>
