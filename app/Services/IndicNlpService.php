<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IndicNlpService
{
    protected string $nlpUrl;

    public function __construct()
    {
        $this->nlpUrl = rtrim(config('services.kokoro.url', 'http://127.0.0.1:7860'), '/');
    }

    /**
     * Normalize Indic Unicode text (handles Nuktas, Purna Virama |, zero-width chars).
     * Non-blocking with instantaneous local PHP fallback.
     */
    public function normalize(string $text, string $lang = 'hi'): string
    {
        $text = trim($text);
        if (empty($text)) {
            return '';
        }

        // Only run Indic normalization for Indic scripts
        if ($lang !== 'hi' && $lang !== 'gu' && $lang !== 'mr') {
            return $text;
        }

        try {
            $response = Http::timeout(1.0)->withoutVerifying()->post("{$this->nlpUrl}/v1/nlp/normalize", [
                'text' => $text,
                'lang' => $lang,
            ]);

            if ($response->successful()) {
                $normalized = $response->json('normalized_text');
                if (!empty($normalized)) {
                    return $normalized;
                }
            }
        } catch (\Throwable $e) {
            // Python service offline or busy - smoothly proceed to fallback
        }

        return $this->fallbackNormalize($text);
    }

    /**
     * Split Indic text into sentences respecting abbreviations/honorifics.
     *
     * @return string[]
     */
    public function splitSentences(string $text, string $lang = 'hi'): array
    {
        $text = trim($text);
        if (empty($text)) {
            return [];
        }

        try {
            $response = Http::timeout(1.5)->withoutVerifying()->post("{$this->nlpUrl}/v1/nlp/process", [
                'text' => $text,
                'lang' => $lang,
            ]);

            if ($response->successful()) {
                $sentences = $response->json('sentences');
                if (is_array($sentences) && !empty($sentences)) {
                    return $sentences;
                }
            }
        } catch (\Throwable $e) {
            // Smoothly proceed to fallback
        }

        return $this->fallbackSplitSentences($text);
    }

    /**
     * Safe PHP-native regex fallback for normalization.
     */
    public function fallbackNormalize(string $text): string
    {
        // Convert ASCII pipe '|' to Devanagari Purna Virama '।'
        $text = str_replace('|', "\u{0964}", $text);

        // Strip invisible zero-width characters (ZWJ, ZWNJ, BOM, soft hyphen)
        $text = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00AD}]/u', '', $text);

        // Standardize common Devanagari punctuation combinations
        $text = preg_replace('/([\x{0900}-\x{097F}]):/u', '$1' . "\u{0903}", $text);

        return $text;
    }

    /**
     * Safe PHP-native sentence splitter fallback.
     */
    public function fallbackSplitSentences(string $text): array
    {
        $normalized = $this->fallbackNormalize($text);
        $parts = preg_split('/([\x{0964}\?!]+)/u', $normalized, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
        $sentences = [];

        for ($i = 0; $i < count($parts); $i += 2) {
            $sentence = $parts[$i];
            if (isset($parts[$i + 1])) {
                $sentence .= $parts[$i + 1];
            }
            $sentence = trim($sentence);
            if (!empty($sentence)) {
                $sentences[] = $sentence;
            }
        }

        return !empty($sentences) ? $sentences : [$normalized];
    }
}
