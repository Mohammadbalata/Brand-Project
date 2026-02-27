<?php

namespace App\Exceptions;

use RuntimeException;

class SeparationOfDutyException extends RuntimeException
{
    public function __construct(string $message = 'Separation of duty violation: the same user cannot perform both actions.')
    {
        parent::__construct($message);
    }
}
