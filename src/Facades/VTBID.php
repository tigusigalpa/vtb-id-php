<?php

namespace Tigusigalpa\VTBID\Facades;

use Illuminate\Support\Facades\Facade;

class VTBID extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'vtbid';
    }
}
