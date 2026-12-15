<x-layouts.base>
    <div class="wrapper">
        <h1>Komende Wedstrijden</h1>

        @forelse ($games as $game)
            <section class="upcomingGame">
                @include('partials.upcoming-game', ['game' => $game])
            </section>
        @empty
            <p>Er zijn momenteel geen komende wedstrijden.</p>
        @endforelse
    </div>
</x-layouts.base>
