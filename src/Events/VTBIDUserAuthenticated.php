<?php

namespace Tigusigalpa\VTBID\Events;

use Tigusigalpa\VTBID\DTO\VTBIDUser;

class VTBIDUserAuthenticated
{
    public VTBIDUser $user;
    public array $tokenData;

    public function __construct(VTBIDUser $user, array $tokenData)
    {
        $this->user = $user;
        $this->tokenData = $tokenData;
    }
}
