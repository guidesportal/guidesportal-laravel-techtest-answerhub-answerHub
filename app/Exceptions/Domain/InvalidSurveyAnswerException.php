<?php

namespace App\Exceptions\Domain;

use DomainException;

final class InvalidSurveyAnswerException extends DomainException
{
    public function __construct(string $message = 'Invalid survey answer payload')
    {
        parent::__construct($message);
    }
}
