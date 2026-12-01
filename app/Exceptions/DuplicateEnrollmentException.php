<?php

namespace App\Exceptions;

use Exception;

class DuplicateEnrollmentException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'Student is already enrolled in this course offering.'
        );
    }
}