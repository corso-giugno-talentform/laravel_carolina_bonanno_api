<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AnimeController extends Controller
{
    public function index()
    {
        $genres = Http::get('https://api.jikan.moe/v4/genres/anime')->json();
        return view('anime.index', ['genres' => $genres['data']]);
    }

    public function genre($id)
    {
        $anime = Http::get('https://api.jikan.moe/v4/anime?genres=' . $id)->json();
        //dd($anime);
        return view('anime.genre', ['anime' => $anime['data']]);
    }

    public function detail($id)
    {
        $detail = Http::get('https://api.jikan.moe/v4/anime/' . $id)->json(); //anime id
        //dd($detail['data']);
        return view('anime.detail', ['detail' => $detail['data']]);
    }
}
