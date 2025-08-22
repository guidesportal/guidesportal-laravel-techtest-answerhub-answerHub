<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemBAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array $payload): SurveyAnswerDTO
    {
        if (!isset($payload['survey_code']) || !is_string($payload['survey_code']) || $payload['survey_code'] === '') {
            throw new InvalidSurveyAnswerException('System B: missing "survey_code".');
        }


        if (!isset($payload['external_qid']) || $payload['external_qid'] === '') {
            throw new InvalidSurveyAnswerException('System B: missing "external_qid".');
        }

        if (!isset($payload['participant']['email']) || !is_string($payload['participant']['email']) || $payload['participant']['email'] === '') {
            throw new InvalidSurveyAnswerException('System B: missing "participant.email".');
        }

        if (!isset($payload['rating']['value']) || !is_numeric($payload['rating']['value'])) {
            throw new InvalidSurveyAnswerException('System B: "rating.value" must be numeric.');
        }

        if (!isset($payload['created_at']) || !is_numeric($payload['created_at'])) {
            throw new InvalidSurveyAnswerException('System B: "created_at" must be a unix timestamp.');
        }

        $email     = $payload['participant']['email'];
        $surveyId  = $payload['survey_code'];
        $question  = (string) $payload['external_qid'];
        $answerVal = (int) $payload['rating']['value'];


        $answeredAt = date('c', (int) $payload['created_at']);

        $answers = [[
            'question_id' => $question,
            'answer'      => $answerVal,
            'answered_at' => $answeredAt,
        ]];

        return new SurveyAnswerDTO(
            email: $email,
            surveyId: $surveyId,
            answers: $answers
        );
    }
}
