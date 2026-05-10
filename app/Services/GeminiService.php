<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    public function __construct(
        private string $apiKey = '',
        private string $model = 'gemini-2.0-flash',
    ) {
        $this->apiKey = (string) config('gemini.api_key', env('GEMINI_API_KEY', ''));
        $this->model = (string) config('gemini.model', 'gemini-2.0-flash');
    }

    public function generateChatReply(string $userMessage, ?string $systemContext = null): string
    {
        if ($this->apiKey === '') {
            return 'Chat is not configured. Please set GEMINI_API_KEY in the environment.';
        }
        $url = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            $this->model,
            urlencode($this->apiKey)
        );
        $text = 'You are a friendly fashion e-commerce shopping assistant. Help with sizing, returns policy in general terms, and navigating the store. Be concise. ';
        if ($systemContext) {
            $text .= "Store context: {$systemContext}\n\n";
        }
        $text .= "Customer: {$userMessage}";

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $text]],
                ],
            ],
            'generationConfig' => [
                'maxOutputTokens' => 1024,
                'temperature' => 0.7,
            ],
        ];
        try {
            $res = Http::timeout(30)->withHeaders(['Content-Type' => 'application/json'])->post($url, $payload);
            if (! $res->successful()) {
                Log::warning('Gemini API error', ['body' => $res->body(), 'status' => $res->status()]);

                return 'Sorry, the assistant is temporarily unavailable. Please try again later.';
            }
            $data = $res->json();
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if (! is_string($text) || $text === '') {
                return 'Sorry, I could not generate a response.';
            }

            return $text;
        } catch (\Throwable $e) {
            Log::error('Gemini exception', ['e' => $e->getMessage()]);

            return 'Sorry, something went wrong. Please try again in a moment.';
        }
    }
}
