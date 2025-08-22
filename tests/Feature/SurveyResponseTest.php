<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\Surveys\SurveyAnswerServiceInterface;
use App\Services\Surveys\SurveyAnswerService;

class SurveyResponseTest extends TestCase
{
    private function mockSurveyAnswerService(bool $result = true): void
    {
        $mock = $this->createMock(SurveyAnswerServiceInterface::class);
        $mock->method('perform')->willReturn($result);

        $this->app->instance(SurveyAnswerServiceInterface::class, $mock);
        $this->app->instance(SurveyAnswerService::class, $mock);
    }

    public function test_systemA_sampleA_should_pass()
    {
        $this->mockSurveyAnswerService(true);

        $payload = json_decode(
            file_get_contents(storage_path('app/samples/systemA-sampleA.json')),
            true
        );

        $this->postJson('/api/external/survey-responses/system-a', $payload)
            ->assertStatus(200);
    }

    public function test_systemA_sampleB_should_fail()
    {
        $payload = json_decode(
            file_get_contents(storage_path('app/samples/systemA-sampleB.json')),
            true
        );

        $this->postJson('/api/external/survey-responses/system-a', $payload)
            ->assertStatus(422);
    }

    public function test_systemB_sampleA_should_pass()
    {
        $this->mockSurveyAnswerService(true);

        $payload = json_decode(
            file_get_contents(storage_path('app/samples/systemB-sampleA.json')),
            true
        );

        $this->postJson('/api/external/survey-responses/system-b', $payload)
            ->assertStatus(200);
    }

    public function test_systemB_sampleB_should_fail()
    {
        $payload = json_decode(
            file_get_contents(storage_path('app/samples/systemB-sampleB.json')),
            true
        );

        $this->postJson('/api/external/survey-responses/system-b', $payload)
            ->assertStatus(422);
    }

    public function test_systemC_sampleA_should_pass()
    {
        $this->mockSurveyAnswerService(true);

        $payload = json_decode(
            file_get_contents(storage_path('app/samples/systemC-sampleA.json')),
            true
        );

        $this->postJson('/api/external/survey-responses/system-c', $payload)
            ->assertStatus(200);
    }

    public function test_systemD_sampleA_should_pass()
    {
        $this->mockSurveyAnswerService(true);

        $xml = file_get_contents(storage_path('app/samples/systemD-sampleA.xml'));

        $this->post(
            '/api/external/survey-responses/system-d',
            [],
            ['Content-Type' => 'application/xml'],
            [],
            [],
            $xml
        )->assertStatus(200);
    }

    public function test_systemE_sampleA_should_pass()
    {
        $this->mockSurveyAnswerService(true);

        $csv = file_get_contents(storage_path('app/samples/systemE-sampleA.csv'));

        $this->post(
            '/api/external/survey-responses/system-e',
            [],
            ['Content-Type' => 'text/csv'],
            [],
            [],
            $csv
        )->assertStatus(200);
    }
}
