<?php

namespace Tests;

use App\Services\Admin\Domain\DomainService;
use App\Traits\Test\Authenticate;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use LazilyRefreshDatabase, Authenticate;

    protected DomainService $domainService;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        $this->domainService = app(DomainService::class);
    }
}
