<x-main>
    <h1>Lista Anime</h1>
    <ul>
        @foreach ($anime as $element)
            <li><a href="{{ route('anime.detail', ['id' => $element['mal_id']]) }}">{{ $element['title'] }}</a>
            </li>
        @endforeach
    </ul>
</x-main>
