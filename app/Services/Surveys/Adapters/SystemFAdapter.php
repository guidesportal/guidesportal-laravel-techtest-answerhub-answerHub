<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemFAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array|string $payload): SurveyAnswerDTO
    {
        if (!is_array($payload)) {
            throw new InvalidSurveyAnswerException('System F: payload must be array.');
        }

        if (!isset($payload['email']) || $payload['email'] === '') {
            throw new InvalidSurveyAnswerException('System F: missing "email".');
        }

        if (!isset($payload['surveyId']) || $payload['surveyId'] === '') {
            throw new InvalidSurveyAnswerException('System F: missing "surveyId".');
        }

        if (!isset($payload['answers']) || !is_array($payload['answers']) || empty($payload['answers'])) {
            throw new InvalidSurveyAnswerException('System F: missing or invalid "answers".');
        }

        $answers = [];
        foreach ($payload['answers'] as $answer) {
            if (!isset($answer['question_id'], $answer['answer'], $answer['answered_at'])) {
                throw new InvalidSurveyAnswerException('System F: malformed answer entry.');
            }

            $answers[] = [
                'question_id' => $answer['question_id'],
                'answer' => $answer['answer'],
                'answered_at' => $answer['answered_at'],
            ];
        }

        return new SurveyAnswerDTO(
            email: $payload['email'],
            surveyId: $payload['surveyId'],
            answers: $answers
        );
    }
}
