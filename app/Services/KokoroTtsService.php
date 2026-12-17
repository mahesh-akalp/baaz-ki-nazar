<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KokoroTtsService
{
    protected string $baseUrl;
    protected array $voices;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.kokoro.url', 'http://127.0.0.1:7860'), '/');
        $this->voices = config('services.kokoro.voices', [
            'en' => 'af_heart',
            'hi' => 'hf_alpha',
        ]);
    }

    /**
     * Synthesize speech for English, Hindi, Gujarati, Marathi, Bengali, Tamil text.
     * Returns binary audio data or null on failure.
     */
    public function synthesize(string $text, string $lang = 'en', float $speed = 1.0): ?string
    {
        $text = trim($text);
        if (empty($text)) {
            return null;
        }

        // Clean and normalize text using SpeechNormalizer
        $normalizedText = SpeechNormalizer::normalize($text, $lang);

        // 1. Attempt local Kokoro neural service if available (quick 1.5s timeout)
        try {
            $voice = $this->voices[$lang] ?? ($lang === 'hi' ? 'hf_alpha' : 'af_heart');
            $response = Http::timeout(1.5)->withoutVerifying()->post("{$this->baseUrl}/v1/audio/speech", [
                'model' => 'kokoro',
                'input' => $normalizedText,
                'voice' => $voice,
                'speed' => $speed,
                'response_format' => 'mp3',
            ]);

            if ($response->successful() && strlen($response->body()) > 100) {
                return $response->body();
            }
        } catch (\Throwable $e) {
            // Local Kokoro offline or timed out, fall back to high-availability Google TTS
        }

        // 2. High-availability fallback via Google Translate TTS
        try {
            $ttsLang = match ($lang) {
                'hi' => 'hi',
                'gu' => 'gu',
                'mr' => 'mr',
                'bn' => 'bn',
                'ta' => 'ta',
                default => 'en',
            };

            // Truncate if single chunk is unusually long for single query
            $queryText = mb_substr($normalizedText, 0, 200);

            $response = Http::withoutVerifying()
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                    'Referer' => 'https://translate.google.com/',
                ])
                ->timeout(6)
                ->get('https://translate.google.com/translate_tts', [
                    'ie' => 'UTF-8',
                    'tl' => $ttsLang,
                    'client' => 'tw-ob',
                    'q' => $queryText,
                ]);

            if ($response->successful() && strlen($response->body()) > 100) {
                return $response->body();
            }
        } catch (\Throwable $e) {
            Log::error("TTS fallback synthesis error: {$e->getMessage()}");
        }

        return null;
    }
}
