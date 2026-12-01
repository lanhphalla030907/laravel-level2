<?php

namespace App\Exceptions;

use Exception;

class EnrollmentCannotBeCancelledException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'This enrollment cannot be cancelled.'
        );
    }
}