<x-layouts.base>
    <div class="wrapper">

        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif
        <div class="login">
            <h1>Creëer een team</h1>
            <form action="{{route('coach.store')}}" method="POST">
                @csrf
                <div class="formgroup">
                    <label for="name">Team naam:</label>
                    <input type="text" placeholder="Team naam:" name="name">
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
