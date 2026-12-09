<link rel="stylesheet" href="{{ asset ('css/style.css') }}">

<x-layouts.base>
    <div class="wrapper">
        <div class="login">
            <h3>Create account</h3>
            <form action="{{ route('registerAdmin.store') }}" method="POST">
                @csrf
                <div class="formgroup">
                    <label for="name">Naam: </label>
                    <input type="text" placeholder="Vul naam in:" name="name">
                </div>

                <br>
                <div class="formgroup">
                    <label for="email">Email: </label>
                    <input type="email" placeholder="Vul email in:" name="email">
                </div>

                <br>
                <div class="formgroup">
                    <label for="password">Wachtwoord: </label>
                    <input type="password" placeholder="Vul wachtwoord in:" name="password">
                </div>

                <br>
                <div class="formgroup">
                    <label for="password_confirmation">Wachtwoord herhalen: </label>
                    <input type="password" placeholder="Vul wachtwoord in:" name="password_confirmation">
                </div>

                <br>
                @auth
                <div class="formgroup">
                    <label for="is_coach">
                        Coach
                        <input type="checkbox" name="is_coach" id="is_coach" value="1">
                    </label>
                </div>

                    <br>
                <div class="formgroup">
                    <label for="is_admin">
                        Admin
                        <input type="checkbox" name="is_admin" id="is_admin" value="1">
                    </label>
                </div>

                    <br>
                @endauth
                <input type="submit" value="Registreren">
            </form>
        </div>

    </div>
</x-layouts.base>
