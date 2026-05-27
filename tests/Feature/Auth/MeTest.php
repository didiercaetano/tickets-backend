<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MeTest extends TestCase
{

    function test_obtener_informacion_usuario(): void
    {
        $this->login()
            ->getJson(route('admin.auth.me'))
            ->assertOk();
    }

    function test_obtener_informacion_usuario_fallido(): void
    {
        $this->getJson(route('admin.auth.me'))->assertUnauthorized();
    }
}
