<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemAAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array $payload): SurveyAnswerDTO
    {
        if (!isset($payload['email']) || !is_string($payload['email']) || $payload['email'] === '') {
            throw new InvalidSurveyAnswerException('System A: missing "email".');
        }
        if (!isset($payload['survey']) || !is_string($payload['survey']) || $payload['survey'] === '') {
            throw new InvalidSurveyAnswerException('System A: missing "survey".');
        }

        if (!isset($payload['qid']) || $payload['qid'] === '') {
            throw new InvalidSurveyAnswerException('System A: missing "qid".');
        }

        $questionId = $payload['qid'];

        if (!isset($payload['score']) || !is_numeric($payload['score'])) {
            throw new InvalidSurveyAnswerException('System A: "score" must be numeric.');
        }


        if (!isset($payload['submitted_at']) || $payload['submitted_at'] === '') {
            throw new InvalidSurveyAnswerException('System A: missing "submitted_at".');
        }

        $answers = [[
            'question_id' => (string) $questionId,
            'answer'      => (int) $payload['score'],
            'answered_at' => $payload['submitted_at'],
        ]];

        return new SurveyAnswerDTO(
            email: $payload['email'],
            surveyId: $payload['survey'],
            answers: $answers
        );
    }
}
