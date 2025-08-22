<?php

namespace App\Services\Surveys;

interface SurveyAnswerServiceInterface
{
    public function perform(array $payload, string $system): bool;
}
