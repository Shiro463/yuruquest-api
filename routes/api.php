<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\GachaController;

Route::post('/login', function (Request $request) {

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'message' => 'ログイン失敗'
        ], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return [
        'token' => $token
    ];
});


Route::post('/register', function(Request $request){



        $user =
            User::create([

                'name'=>
                    $request->name,

                'email'=>
                    $request->email,

                'password'=>
                    bcrypt(
                        $request->password
                    ),

                'stone'=>999999

            ]);

        $token =
            $user
            ->createToken(
                'api-token'
            )
            ->plainTextToken;

        return [

            'token'=>$token

        ];

    }
);


Route::middleware('auth:sanctum')->group(function(){

    Route::post('/gacha',
        [GachaController::class,'draw']
    );

    Route::get('/my-cards',
        [GachaController::class,'myCards']
    );

    Route::get('/gacha-logs',
        [GachaController::class,'logs']
    );

    Route::delete(
        '/gacha-logs/cache',
        [GachaController::class,'clearCache']
    );

});