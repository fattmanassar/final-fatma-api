<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    protected string $apiKey;
    protected string $endpoint;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent";
    }

    public function analyzeCareerResult(array $scores)
    {
        $prompt = $this->buildPrompt($scores);

        $response = Http::post(
            $this->endpoint . '?key=' . $this->apiKey,
            [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $prompt]
                        ]
                    ]
                ]
            ]
        );

        return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;
    }

    protected function buildPrompt(array $scores): string
    {
        return "
        عندي نتائج اختبار ميول تقنية، هذه الدرجات لكل مسار:

        Frontend: {$scores['frontend']}
        Backend: {$scores['backend']}
        Mobile: {$scores['mobile']}
        Data: {$scores['data']}
        UI/UX: {$scores['uiux']}
        Cybersecurity: {$scores['security']}

        المطلوب:
        - تحديد أفضل مسار
        - شرح السبب
        - إعطاء نصائح عملية للمبتدئ
        ";
    }
}
