<?php

namespace App\Services\Surveys\Adapters;

use App\Services\Surveys\DTOs\SurveyAnswerDTO;
use App\Exceptions\Domain\InvalidSurveyAnswerException;

final class SystemDAdapter implements SurveyAnswerAdapterInterface
{
    public function adapt(array|string $payload): SurveyAnswerDTO
    {

        if (is_string($payload)) {
            $xml = simplexml_load_string($payload, "SimpleXMLElement", LIBXML_NOERROR);
            if ($xml === false) {
                throw new InvalidSurveyAnswerException('System D: invalid XML format.');
            }
            $payload = json_decode(json_encode($xml), true);
        }

        if (!isset($payload['participant']) || $payload['participant'] === '') {
            throw new InvalidSurveyAnswerException('System D: missing participant (email).');
        }
        if (!isset($payload['survey']) || $payload['survey'] === '') {
            throw new InvalidSurveyAnswerException('System D: missing survey.');
        }
        if (!isset($payload['question']) || $payload['question'] === '') {
            throw new InvalidSurveyAnswerException('System D: missing question.');
        }
        if (!isset($payload['score']) || !is_numeric($payload['score'])) {
            throw new InvalidSurveyAnswerException('System D: score must be numeric.');
        }
        if (!isset($payload['date']) || $payload['date'] === '') {
            throw new InvalidSurveyAnswerException('System D: missing date.');
        }

        $answers = [[
            'question_id' => $payload['question'],
            'answer'      => (int) $payload['score'],
            'answered_at' => $payload['date'],
        ]];

        return new SurveyAnswerDTO(
            email: $payload['participant'],
            surveyId: $payload['survey'],
            answers: $answers
        );
    }
}
