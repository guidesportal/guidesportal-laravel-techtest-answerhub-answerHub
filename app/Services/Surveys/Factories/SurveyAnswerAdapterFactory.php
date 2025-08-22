<?php

namespace App\Services\Surveys\Factories;

use App\Services\Surveys\Adapters\{
    SurveyAnswerAdapterInterface,
    SystemAAdapter,
    SystemBAdapter,
    SystemCAdapter,
    SystemDAdapter,
    SystemEAdapter,
    SystemFAdapter
};

final class SurveyAnswerAdapterFactory
{
    public function forSystem(string $system): SurveyAnswerAdapterInterface
    {
        return match ($system) {
            'A' => new SystemAAdapter(),
            'B' => new SystemBAdapter(),
            'C' => new SystemCAdapter(),
            'D' => new SystemDAdapter(),
            'E' => new SystemEAdapter(),
            'F' => new SystemFAdapter(),
            default => throw new \InvalidArgumentException("Unknown system $system"),
        };
    }
}
