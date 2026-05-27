<?php

namespace Tests\Feature\Auth;

use App\Facades\Test\TestUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SignInTest extends TestCase
{

    function test_autenticacion_exitosa(): void
    {
        $payload = [
            'a' => 'marcev',
            'b' => 'marco123**',
            'c' => 'Personal',
            'd' => '10.0.0.0',
            'e' => 'token'
        ];

        $this->postJson(route('auth.sign-in'), $payload)->assertOk();
    }

    function test_autenticacion_fallida(): void
    {
        $payload = [
            'a' => 'unknown',
            'b' => 'password',
            'c' => 'Role',
            'd' => '0.0.0.0',
            'e' => 'invalid-token'
        ];

        $this->postJson(route('auth.sign-in'), $payload)->assertUnauthorized();
    }
}
