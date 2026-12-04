<link rel="stylesheet" href="{{ asset ('css/style.css') }}">

<x-layouts.base>
    <div class="wrapper">
        <div class="login">
            <h3>Login</h3>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="formGroup">
                    <label for="email">Email: </label>
                    <div class="inputFormContact">
                        <input type="email" placeholder="Vul email in:" name="email">
                    </div>
                </div>
                <br>
                <div class="formGroup">
                    <label for="password">Wachtwoord: </label>
                    <div class="inputFormContact">
                        <input type="password" placeholder="Vul wachtwoord in:" name="password">
                    </div>
                </div>
                <br>
                <input type="submit" value="Login">
            </form>
        </div>

    </div>
</x-layouts.base>
