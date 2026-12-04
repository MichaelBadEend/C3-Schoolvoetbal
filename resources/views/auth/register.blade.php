<link rel="stylesheet" href="{{ asset ('css/style.css') }}">

<x-layouts.base>
    <div class="wrapper">
        <div class="login">
            <h3>Register</h3>
            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="formGroup">
                    <label for="name">Naam: </label>
                    <div class="inputFormContact">
                        <input type="text" name="name">
                    </div>
                </div>
                <div class="formGroup">
                    <label for="email">Email: </label>
                    <div class="inputFormContact">
                        <input type="email" name="email">
                    </div>
                </div>
                <div class="formGroup">
                    <label for="password">Wachtwoord: </label>
                    <div class="inputFormContact">
                        <input type="password" name="password">
                    </div>
                </div>
                <div class="formGroup">
                    <label for="password_confirmation">Wachtwoord herhalen: </label>
                    <div class="inputFormContact">
                        <input type="password" name="password_confirmation">
                    </div>
                </div>
                <div class="formGroup">
                    <input type="submit" value="Registreren">
                </div>
            </form>
        </div>

    </div>
</x-layouts.base>
