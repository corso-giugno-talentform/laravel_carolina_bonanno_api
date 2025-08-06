<x-main>
    <h1>CoinMarketCap API</h1>
    <table>
        <tr>
            <th>Name</th>
            <th>Symbol</th>
            <th>Slug</th>
            <th>CMC Rank</th>
        </tr>
        @foreach ($response as $element)
            <tr>
                <td>{{ $element['name'] }}</td>
                <td>{{ $element['symbol'] }}</td>
                <td>{{ $element['slug'] }}</td>
                <td>{{ $element['cmc_rank'] }}</td>
            </tr>
        @endforeach
    </table>
</x-main>
