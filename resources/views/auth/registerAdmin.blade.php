<x-layouts.base>
    <div class="wrapper">
        <form action="{{ route('registerAdmin.store') }}" method="POST">
            @csrf
            <label for="name">Naam: </label>
            <input type="text" name="name">
            <br>
            <label for="email">Email: </label>
            <input type="email" name="email">
            <br>
            <label for="password">Wachtwoord: </label>
            <input type="password" name="password">
            <br>
            <label for="password_confirmation">Wachtwoord herhalen: </label>
            <input type="password" name="password_confirmation">
            <br>
            @auth
                <label for="is_coach">
                    Coach
                    <input type="checkbox" name="is_coach" id="is_coach" value="1">
                </label>
                <br>
                <label for="is_admin">
                    Admin
                    <input type="checkbox" name="is_admin" id="is_admin" value="1">
                </label>
                <br>
            @endauth
            <input type="submit" value="Registreren">
        </form>
    </div>
</x-layouts.base>
