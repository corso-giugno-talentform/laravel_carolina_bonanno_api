<x-main>
    <h1>Lista Generi Anime</h1>
    <ul>
        @foreach ($genres as $genre)
            <li><a href="{{ route('anime.genre', ['id' => $genre['mal_id']]) }}">{{ $genre['name'] }} - TOT:
                    {{ $genre['count'] }}</a></li>
        @endforeach
    </ul>
</x-main>
