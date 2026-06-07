<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Card;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::firstOrCreate(

            [
                'email'=>'test@example.com'
            ],

            [
                'name'=>'Test User',
                'password'=>bcrypt('password'),
                'stone'=>999999
            ]
        );

        Card::firstOrCreate([
            'name'=>'くまモン'
        ],[
            'city'=>'熊本市',
            'prefecture'=>'熊本県',
            'rarity'=>'SSR',
            'attack'=>9000,
            'defense'=>8500
        ]);

        Card::firstOrCreate([
            'name'=>'ひこにゃん'
        ],[
            'city'=>'彦根市',
            'prefecture'=>'滋賀県',
            'rarity'=>'SR',
            'attack'=>7200,
            'defense'=>6800
        ]);

        Card::firstOrCreate([
            'name'=>'ふっかちゃん'
        ],[
            'city'=>'深谷市',
            'prefecture'=>'埼玉県',
            'rarity'=>'R',
            'attack'=>5000,
            'defense'=>4300
        ]);

        $this->call([
            GachaLogSeeder::class
        ]);
    }
}