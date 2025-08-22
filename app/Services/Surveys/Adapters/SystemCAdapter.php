<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemCAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array $payload): SurveyAnswerDTO
    {
        if (!isset($payload['survey']['surveyId']) || $payload['survey']['surveyId'] === '') {
            throw new InvalidSurveyAnswerException('System C: missing "survey.surveyId".');
        }

        if (!isset($payload['survey']['questionId']) || $payload['survey']['questionId'] === '') {
            throw new InvalidSurveyAnswerException('System C: missing "survey.questionId".');
        }

        if (!isset($payload['email_recipient'], $payload['email_host'])) {
            throw new InvalidSurveyAnswerException('System C: missing email_recipient or email_host.');
        }

        if (!isset($payload['answer']) || $payload['answer'] === '') {
            throw new InvalidSurveyAnswerException('System C: missing "answer".');
        }

        if (!isset($payload['submitted']) || $payload['submitted'] === '') {
            throw new InvalidSurveyAnswerException('System C: missing "submitted".');
        }


        $email = $payload['email_recipient'] . '@' . $payload['email_host'];

        $answers = [[
            'question_id' => (string) $payload['survey']['questionId'],
            'answer'      => $payload['answer'],
            'answered_at' => $payload['submitted'],
        ]];

        return new SurveyAnswerDTO(
            email: $email,
            surveyId: $payload['survey']['surveyId'],
            answers: $answers
        );
    }
}
