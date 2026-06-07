<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Card;

class CardSeeder extends Seeder
{
    public function run(): void
    {
        Card::create([
            'name' => 'くまモン',
            'city' => '熊本市',
            'prefecture' => '熊本県',
            'rarity' => 'SSR',
            'attack' => 9800,
            'defense' => 8200,
        ]);

        Card::create([
            'name' => 'ひこにゃん',
            'city' => '彦根市',
            'prefecture' => '滋賀県',
            'rarity' => 'SR',
            'attack' => 7200,
            'defense' => 6800,
        ]);

        Card::create([
            'name' => 'ふっかちゃん',
            'city' => '深谷市',
            'prefecture' => '埼玉県',
            'rarity' => 'R',
            'attack' => 5000,
            'defense' => 4300,
        ]);
    }
}