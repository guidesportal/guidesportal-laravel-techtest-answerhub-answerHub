<?php

namespace App\Services\Surveys\DTOs;

final class SurveyAnswerDTO
{
    public function __construct(
        public  string $email,
        public  string $surveyId,
        public  array  $answers
    )
    {
    }
}
