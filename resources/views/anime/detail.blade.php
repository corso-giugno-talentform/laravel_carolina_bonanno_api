<x-main>
    <h1>{{ $detail['title'] }}</h1>
    <img src="{{ $detail['images']['jpg']['image_url'] }}" alt="">
    <p><strong>Synopsis:</strong> {{ $detail['synopsis'] }}</p>
</x-main>
