<?php

namespace Tigusigalpa\VTBID\Events;

class VTBIDAuthenticationFailed
{
    public string $error;
    public ?string $errorDescription;

    public function __construct(string $error, ?string $errorDescription = null)
    {
        $this->error = $error;
        $this->errorDescription = $errorDescription;
    }
}
