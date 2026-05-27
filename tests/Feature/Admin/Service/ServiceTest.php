<?php

namespace Tests\Feature\Admin\Ticket;

use App\Facades\Test\TestUser;
use App\Models\Service;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(TestUser::create()->get());
    }

    function test_obtener_dominio(): void
    {
        $this->getJson(route('admin.service.domain'))->assertOk();
    }
}
