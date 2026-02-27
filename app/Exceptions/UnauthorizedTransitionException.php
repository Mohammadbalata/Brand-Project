<?php

namespace App\Exceptions;

use RuntimeException;

class UnauthorizedTransitionException extends RuntimeException
{
    public function __construct(string $role, string $from, string $to)
    {
        parent::__construct("Role [{$role}] is not authorized to transition from [{$from}] to [{$to}].");
    }
}
