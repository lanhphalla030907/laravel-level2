<?php

namespace App\Exceptions;

use Exception;

class ClassCapacityExceededException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'This class has reached its maximum capacity.'
        );
    }
}