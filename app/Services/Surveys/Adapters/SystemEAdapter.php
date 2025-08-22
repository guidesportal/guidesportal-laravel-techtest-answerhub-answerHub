<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemEAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array|string $payload): SurveyAnswerDTO
    {
        if (is_string($payload)) {
            $rows = array_map('str_getcsv', explode("\n", trim($payload)));
            if (count($rows) < 2) {
                throw new InvalidSurveyAnswerException('System E: invalid CSV format.');
            }
            $headers = array_map('trim', $rows[0]);
            $dataRows = array_slice($rows, 1);

            $answers = [];
            $email = null;
            $surveyId = null;

            foreach ($dataRows as $row) {
                if (count($row) !== count($headers)) {
                    continue;
                }
                $assoc = array_combine($headers, $row);

                if (!$assoc || !isset($assoc['survey'], $assoc['email'], $assoc['question_id'], $assoc['answer_time'], $assoc['answer'])) {
                    throw new InvalidSurveyAnswerException('System E: missing required fields in CSV.');
                }

                $email = $assoc['email'];
                $surveyId = $assoc['survey'];

                $answers[] = [
                    'question_id' => $assoc['question_id'],
                    'answer' => $assoc['answer'],
                    'answered_at' => $assoc['answer_time'],
                ];
            }

            if (!$email || !$surveyId || empty($answers)) {
                throw new InvalidSurveyAnswerException('System E: could not parse CSV correctly.');
            }

            return new SurveyAnswerDTO(
                email: $email,
                surveyId: $surveyId,
                answers: $answers
            );
        }

        throw new InvalidSurveyAnswerException('System E: payload must be CSV string.');
    }
}
