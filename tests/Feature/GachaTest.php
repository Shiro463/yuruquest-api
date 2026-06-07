<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GachaTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_success()
    {
        User::create([

            'name'=>'alice',

            'email'=>'alice@test.com',

            'password'=>bcrypt('secret'),

            'stone'=>999999
        ]);

        $response =
            $this->postJson(
                '/api/login',
                [

                    'email'=>'alice@test.com',

                    'password'=>'secret'
                ]
            );

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'token'
            ]);
    }

    public function test_gacha_requires_auth()
    {
        $response =
            $this->postJson(
                '/api/gacha'
            );

        $response
            ->assertStatus(401);
    }

    public function test_gacha_draw_success()
    {
        $user =
            User::factory()->create([

                'stone'=>999999
            ]);

        Sanctum::actingAs(
            $user
        );

        $response =
            $this->postJson(
                '/api/gacha'
            );

        $response
            ->assertStatus(200)
            ->assertJsonStructure([

                'result',

                'remain_stone',

                'obtained_card'
            ]);
    }

protected function setUp(): void
{
    parent::setUp();

    $this->seed(
        \Database\Seeders\CardSeeder::class
    );
}

}