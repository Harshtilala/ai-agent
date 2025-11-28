<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiAIService
{
    public function generateText($prompt)
    {
        $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY');

        $response = Http::withHeaders(['Content-Type' => 'application/json'])->post($apiUrl, [
            'contents' => [
                'parts' => [
                    [
                        'text' => $prompt
                    ]
                ]
            ]
        ]);

        $data = $response->json();

        if (is_array($data) && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return $data['candidates'][0]['content']['parts'][0]['text'];
        }

        if ($response->ok()) {
            return $response->body();
        }

        return 'Error contacting Gemini API: ' . $response->status();
    }
}
