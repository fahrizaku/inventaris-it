<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_lalu_logout_mematikan_token(): void
    {
        User::factory()->create(['email' => 'a@contoh.test']);
        $token = $this->postJson('/api/login', ['email' => 'a@contoh.test', 'password' => 'password'])
            ->assertOk()->assertJsonMissingPath('user.password')->json('token');

        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('user.role', 'teknisi');
        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->assertDatabaseEmpty('personal_access_tokens');

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_password_salah_ditolak_dan_dibatasi(): void
    {
        User::factory()->create(['email' => 'a@contoh.test']);
        $try = fn () => $this->postJson('/api/login', ['email' => 'a@contoh.test', 'password' => 'salah']);

        foreach (range(1, 6) as $_) {
            $try()->assertUnprocessable();
        }
        $try()->assertTooManyRequests();
    }
}
