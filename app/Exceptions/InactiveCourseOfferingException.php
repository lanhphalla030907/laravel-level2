<?php

namespace App\Exceptions;

use Exception;

class InactiveCourseOfferingException extends Exception
{
    public function __construct()
    {
        parent::__construct(
            'Cannot enroll because this course offering is inactive.'
        );
    }
}