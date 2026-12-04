<link rel="stylesheet" href="{{ asset ('css/style.css') }}">

<x-layouts.base>
    <div class="wrapper">
        <div class="login">
            <h3>Login</h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <label for="email">Email: </label>
                <input type="email" name="email">
                <br>
                <label for="password">Wachtwoord: </label>
                <input type="password" name="password">
                <br>
                <input type="submit" value="Login">
            </form>
        </div>

    </div>
</x-layouts.base>
