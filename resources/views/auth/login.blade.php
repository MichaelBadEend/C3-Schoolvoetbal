<x-layouts.base>
    <div class="wrapper">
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
</x-layouts.base>
