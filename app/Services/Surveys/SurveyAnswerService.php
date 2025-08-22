<?php

namespace App\Services\Surveys;

use App\Repositories\UserRepositoryInterface;
use App\Repositories\SurveyRepositoryInterface;
use App\Repositories\QuestionRepositoryInterface;
use App\Repositories\AnswerRepositoryInterface;
use Illuminate\Support\Facades\Log;
use App\Services\Surveys\Factories\SurveyAnswerAdapterFactory;

class SurveyAnswerService implements SurveyAnswerServiceInterface
{
    public function __construct(
        private UserRepositoryInterface     $userRepo,
        private SurveyRepositoryInterface   $surveyRepo,
        private QuestionRepositoryInterface $questionRepo,
        private AnswerRepositoryInterface   $answerRepo,
        private SurveyAnswerAdapterFactory  $adapterFactory,
    ) {
    }

    /**
     * Adaptar payload y llamar a realPerform().
     */
    public function perform(array $payload, string $system): bool
    {
        $adapter = $this->adapterFactory->forSystem($system);

        $dto = $adapter->adapt($payload);

        return $this->realPerform(
            $dto->email,
            $dto->surveyId,
            $dto->answers
        );
    }

    /**
     * Save survey answers (NO tocar).
     */
    private function realPerform(string $email, string $surveyId, array $answers): bool
    {
        $allFine = true;
        $user = $this->userRepo->findByEmail($email);
        if (!$user) {
            Log::warning("User {$email} not found");
            return false;
        }

        $survey = $this->surveyRepo->find($surveyId);
        if (!$survey) {
            Log::warning("Survey {$surveyId} not found");
            return false;
        }

        foreach ($answers as $answerData) {
            $question = $this->questionRepo->firstBySurveyAndQuestionId($surveyId, $answerData['question_id']);

            if (!$question) {
                $allFine = false;
                Log::warning("Question {$answerData['question_id']} not found in survey {$surveyId}");
                continue; // skip invalid question
            }

            $this->answerRepo->create([
                'user_id' => $user->id,
                'survey' => $surveyId,
                'question_id' => $question->id,
                'answer' => $answerData['answer'],
                'answered_at' => $answerData['answered_at'],
            ]);
        }

        return $allFine;
    }
}
