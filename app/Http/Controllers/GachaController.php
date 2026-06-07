<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\GachaLog;
use App\Models\UserCard;
use App\Services\GachaLogService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GachaController extends Controller
{
    public function draw()
    {
        return DB::transaction(function () {
            $user = Auth::user();
            $cost = 100;

            if ($user->stone < $cost) {
                return response()->json([
                    'result' => 'error',
                    'message' => '石不足'
                ], 400);
            }

            $rand = random_int(1, 100);

            if ($rand <= 5) {
                $rarity = 'SSR';
            } elseif ($rand <= 25) {
                $rarity = 'SR';
            } else {
                $rarity = 'R';
            }

            $card = Card::where('rarity', $rarity)
                ->inRandomOrder()
                ->first();

            UserCard::create([
                'user_id' => $user->id,
                'card_id' => $card->id
            ]);

            GachaLog::create([
                'user_id' => $user->id,
                'card_id' => $card->id,
                'cost' => $cost,
            ]);

            $user->stone -= $cost;
            $user->save();

            return [
                'result' => 'success',
                'remain_stone' => $user->stone,
                'obtained_card' => $card
            ];
        });
    }

    public function myCards()
    {
        $user = Auth::user();

        return UserCard::with('card')
            ->where('user_id', $user->id)
            ->get();
    }

    public function logs(
        GachaLogService $service
    )
    {
        $user = Auth::user();

        return response()->json(

            $service->getLogs(
                $user->id
            )

        );
    }

    public function clearCache(
        GachaLogService $service
    )
    {
        $user = Auth::user();

        return response()->json(

            $service->clearCache(
                $user->id
            )

        );
    }


}