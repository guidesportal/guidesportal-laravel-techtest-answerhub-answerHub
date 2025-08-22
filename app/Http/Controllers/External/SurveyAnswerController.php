<?php

namespace App\Http\Controllers\External;

use App\Services\Surveys\SurveyAnswerServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class SurveyAnswerController
{
    public function __construct(
        private SurveyAnswerServiceInterface $service
    ) {
    }

    public function systemA(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'A');
    }

    public function systemB(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'B');
    }

    public function systemC(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'C');
    }

    public function systemD(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'D');
    }

    public function systemE(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'E');
    }

    public function systemF(Request $request): JsonResponse
    {
        return $this->process($request->all(), 'F');
    }

    private function process(array $payload, string $system): JsonResponse
    {
        try {
            $this->service->perform($payload, $system);
            return response()->json(['status' => 'ok'], 200);
        } catch (\DomainException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Unexpected error'], 500);
        }
    }
}
