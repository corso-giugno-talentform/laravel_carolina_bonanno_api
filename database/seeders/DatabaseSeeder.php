<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /* User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]); */

        /* $cities = Http::get('https://axqvoqvbfjpaamphztgd.functions.supabase.co/comuni')->json();

        foreach ($cities as $city) {
            City::updateOrCreate([
                'nome' => $city['nome'],
                'provincia' => $city['provincia']['nome'],
                'sigla' => $city['provincia']['sigla'],
                'regione' => $city['provincia']['regione'],
                'cap' => $city['cap'],
                'popolazione' => $city['popolazione'],
                'codice' => $city['codice'],
                'codiceCatastale' => $city['codiceCatastale'],
            ]); 
        } */
        $products = Http::get('https://fakestoreapi.com/products')->json();

        foreach ($products as $product) {
            Product::updateOrCreate([
                'title' => $product['title'],
                'price' => $product['price'],
                'description' => $product['description'],
                'category' => $product['category'],
                'image' => $product['image'],
            ]);
        }
    }
}
