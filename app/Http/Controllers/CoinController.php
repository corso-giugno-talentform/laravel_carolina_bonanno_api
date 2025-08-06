<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CoinController extends Controller
{
    public function index()
    {
        $response = Http::withHeaders([
            'X-CMC_PRO_API_KEY' => env('X_CMC_PRO_API_KEY')
        ])->acceptJson()->get('pro-api.coinmarketcap.com/v1/cryptocurrency/listings/latest')->json();
        // @dd($response['data']);
        return view('coins.index', ['response' => $response['data']]);
    }
}
