<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;

interface SurveyAnswerAdapterInterface
{
    /**
     * @param array $payload
     * @return SurveyAnswerDTO
     */
    public function adapt(array $payload): SurveyAnswerDTO;
}
