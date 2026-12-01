<header>
    <img src="{{ asset('img/football.png') }}" alt="voetbal">
    <h1>Schoolvoetbal</h1>
    <nav>
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Registreren</a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <input type="submit" value="Logout">
            </form>
        @endauth
    </nav>
</header>
