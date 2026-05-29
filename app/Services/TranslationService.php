<?php

namespace App\Services;

use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\Cache;

class TranslationService
{
    /**
     * Translate text to target language
     * Uses caching to avoid repeated API calls for same text
     */
    public static function translate($text, $language = 'hi')
    {
        // Don't translate empty strings
        if (empty($text)) {
            return $text;
        }

        // Ensure text is UTF-8 encoded
        if (!mb_check_encoding($text, 'UTF-8')) {
            $text = mb_convert_encoding($text, 'UTF-8', mb_detect_encoding($text));
        }

        // Generate cache key
        $cacheKey = 'translation_' . md5($text . '_' . $language);

        // Check cache first
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        try {
            // Create translator for target language
            $translator = new GoogleTranslate($language);
            
            // Detect source language automatically
            // This will try to determine if text is in English, Hindi, or other language
            $detectedLanguage = self::detectLanguage($text);
            
            // If already in target language, return as-is
            if ($detectedLanguage === $language) {
                return $text;
            }
            
            // Set source language based on detection
            // If not English or Hindi, assume English
            if (in_array($detectedLanguage, ['en', 'hi'])) {
                $translator->setSource($detectedLanguage);
            } else {
                $translator->setSource('en');
            }
            
            $translated = $translator->translate($text);

            // Ensure output is UTF-8
            if (!mb_check_encoding($translated, 'UTF-8')) {
                $translated = mb_convert_encoding($translated, 'UTF-8', mb_detect_encoding($translated));
            }

            // Cache for 30 days
            Cache::put($cacheKey, $translated, 60 * 60 * 24 * 30);

            return $translated;
        } catch (\Exception $e) {
            \Log::warning("Translation failed for text: $text", ['error' => $e->getMessage()]);
            return $text; // Return original text on error
        }
    }

    /**
     * Detect the language of the text
     * Returns 'en', 'hi', or 'auto' for automatic detection
     */
    public static function detectLanguage($text)
    {
        if (empty($text)) {
            return 'en';
        }

        // Remove HTML tags and decode entities for better detection
        $cleanText = strip_tags(html_entity_decode($text));

        // Check for Hindi Unicode characters (Devanagari script)
        // Hindi Unicode range: 0x0900 to 0x097F
        $hindiPattern = '/[\x{0900}-\x{097F}]/u';
        
        // Check for English letters and common English characters
        $englishPattern = '/[a-zA-Z]/';
        
        $hindiMatches = preg_match_all($hindiPattern, $cleanText);
        $englishMatches = preg_match_all($englishPattern, $cleanText);
        
        // Count non-ASCII, non-English characters (could be Hindi)
        $devanagariCount = preg_match_all('/[\x{0900}-\x{097F}]/u', $cleanText);
        
        // If significant Hindi characters detected, it's Hindi
        // Use conservative threshold to avoid false positives
        if ($devanagariCount > 3) {
            return 'hi';
        }
        
        // If more English characters, return English
        if ($englishMatches > 5) {
            return 'en';
        }
        
        // Default to English if uncertain
        return 'en';
    }

    /**
     * Translate array of texts
     */
    public static function translateArray($items, $language = 'hi', $fields = [])
    {
        if (empty($items) || $language === 'en') {
            return $items;
        }

        foreach ($items as $item) {
            foreach ($fields as $field) {
                if (isset($item->$field)) {
                    $item->$field = self::translate($item->$field, $language);
                }
            }
        }

        return $items;
    }

    /**
     * Translate collection
     */
    public static function translateCollection($collection, $language = 'hi', $fields = [])
    {
        if (empty($collection) || $language === 'en') {
            return $collection;
        }

        return $collection->map(function ($item) use ($language, $fields) {
            foreach ($fields as $field) {
                if (isset($item->$field)) {
                    $item->$field = self::translate($item->$field, $language);
                }
            }
            return $item;
        });
    }
}
