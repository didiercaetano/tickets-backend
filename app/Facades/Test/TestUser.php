<?php

namespace App\Facades\Test;

use Illuminate\Support\Facades\Facade;

class TestUser extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'test_user';
    }
}
