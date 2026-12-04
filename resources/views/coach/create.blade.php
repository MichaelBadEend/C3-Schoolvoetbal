<x-layouts.base>
    <div class="wrapper">
        <h1>Creëer een team</h1>
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif

        <form action="{{route('coach.store')}}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Team naam:</label>
                <input type="text" name="name">
            </div>
            <div class="form-group">
                <input type="submit" value="Ok">
            </div>

        </form>


    </div>
</x-layouts.base>
