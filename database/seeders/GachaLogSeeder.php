<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GachaLog;
use App\Models\Card;

class GachaLogSeeder extends Seeder
{
    public function run(): void
    {

        $cardIds =
            Card::pluck('id')->toArray();

        $rows=[];

        for($i=1;$i<=50000;$i++){

            $rows[]=[

                'user_id'=>1,

                'card_id'=>
                    $cardIds[
                        array_rand($cardIds)
                    ],

                'cost'=>100,

                'created_at'=>now(),

                'updated_at'=>now(),

            ];

            if(count($rows)>=1000){

                GachaLog::insert(
                    $rows
                );

                $rows=[];
            }
        }

        echo "50,000件投入完了\n";
    }
}