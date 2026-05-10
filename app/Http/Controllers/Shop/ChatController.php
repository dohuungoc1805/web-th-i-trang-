<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ChatController extends Controller
{
    public function __construct(
        private GeminiService $geminiService,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $key = 'chat:'.($request->user()?->id ?? $request->ip());
        if (RateLimiter::tooManyAttempts($key, 20)) {
            return response()->json(['reply' => 'Too many messages. Please wait a moment.'], 429);
        }
        RateLimiter::hit($key, 60);
        $data = $request->validate(['message' => 'required|string|min:1|max:2000']);
        $ctx = 'Store: '.config('app.name').'. We sell fashion. Payment: cash on delivery.';
        $text = $this->geminiService->generateChatReply($data['message'], $ctx);

        return response()->json(['reply' => $text]);
    }
}
