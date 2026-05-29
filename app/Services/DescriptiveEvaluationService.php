<?php

namespace App\Services;

class DescriptiveEvaluationService
{
    /**
     * Evaluate descriptive answer using keyword matching + similarity
     * 
     * @param string $studentAnswer Student's answer
     * @param string $expectedAnswer Expected/model answer
     * @param int $maxMarks Maximum marks for the question
     * @param int|null $wordLimit Optional word limit
     * @return array Evaluation result with marks, similarity, keyword match percentage, etc.
     */
    public static function evaluate(string $studentAnswer, string $expectedAnswer, int $maxMarks, ?int $wordLimit = null): array
    {
        $studentAnswer = trim($studentAnswer);
        $expectedAnswer = trim($expectedAnswer);
        
        if (empty($studentAnswer)) {
            return [
                'marks' => 0,
                'is_correct' => false,
                'similarity' => 0,
                'keyword_match_percentage' => 0,
                'word_count' => 0,
                'word_limit_exceeded' => false,
                'feedback' => 'No answer provided'
            ];
        }
        
        $wordCount = str_word_count($studentAnswer);
        $wordLimitExceeded = $wordLimit && $wordCount > $wordLimit;
        
        // Initialize scores
        $similarity = 0;
        $keywordMatchPercentage = 0;
        $marks = 0;
        $isCorrect = false;
        $feedback = '';
        
        // Check if answer is too short
        if (strlen($studentAnswer) < 10) {
            return [
                'marks' => 0,
                'is_correct' => false,
                'similarity' => 0,
                'keyword_match_percentage' => 0,
                'word_count' => $wordCount,
                'word_limit_exceeded' => $wordLimitExceeded,
                'feedback' => 'Answer is too short. Please provide a more detailed answer.'
            ];
        }
        
        // If expected answer is provided, use keyword + similarity matching
        if (!empty($expectedAnswer)) {
            // Normalize both answers for comparison (remove extra whitespace, HTML tags)
            $normalizedStudent = trim(strip_tags($studentAnswer));
            $normalizedExpected = trim(strip_tags($expectedAnswer));
            
            // Check for exact or near-exact match first
            $normalizedStudentLower = mb_strtolower($normalizedStudent, 'UTF-8');
            $normalizedExpectedLower = mb_strtolower($normalizedExpected, 'UTF-8');
            
            // Calculate text similarity first
            similar_text($normalizedStudentLower, $normalizedExpectedLower, $similarity);
            
            // If answers are identical or very similar (95%+), mark as correct with full marks
            if ($similarity >= 95 || $normalizedStudentLower === $normalizedExpectedLower) {
                $marks = $maxMarks;
                $isCorrect = true;
                $keywordMatchPercentage = 100;
                $feedback = 'Perfect answer!';
            } else {
                // Extract keywords from expected answer
                $keywords = self::extractKeywords($expectedAnswer);
                
                // Calculate keyword match percentage
                $keywordMatchPercentage = self::calculateKeywordMatch($studentAnswer, $keywords);
                
                // Combine keyword matching (60% weight) and similarity (40% weight)
                $combinedScore = ($keywordMatchPercentage * 0.6) + ($similarity * 0.4);
                
                // Calculate marks based on combined score
                if ($combinedScore >= 90) {
                    $marks = $maxMarks;
                    $isCorrect = true;
                    $feedback = 'Excellent answer! All key points covered.';
                } elseif ($combinedScore >= 75) {
                    $marks = $maxMarks * 0.85;
                    $isCorrect = true;
                    $feedback = 'Very good answer with most key points covered.';
                } elseif ($combinedScore >= 60) {
                    $marks = $maxMarks * 0.70;
                    $isCorrect = true; // Mark as correct if 60%+ score
                    $feedback = 'Good answer, but some key points are missing.';
                } elseif ($combinedScore >= 45) {
                    $marks = $maxMarks * 0.55;
                    $isCorrect = true; // Mark as correct if 45%+ score (partial credit)
                    $feedback = 'Average answer. Several key points are missing.';
                } elseif ($combinedScore >= 30) {
                    $marks = $maxMarks * 0.40;
                    $feedback = 'Below average. Many key points are missing.';
                } elseif ($combinedScore >= 15) {
                    $marks = $maxMarks * 0.25;
                    $feedback = 'Poor answer. Most key points are missing.';
                } else {
                    $marks = $maxMarks * 0.10;
                    $feedback = 'Answer does not match expected content.';
                }
            }
        } else {
            // If no expected answer, use word count as fallback
            $marks = 1;
            
            if ($wordCount >= 100) {
                $marks = $maxMarks * 0.8;
                $isCorrect = true;
                $feedback = 'Detailed answer provided.';
            } elseif ($wordCount >= 50) {
                $marks = $maxMarks * 0.6;
                $feedback = 'Good detailed answer.';
            } elseif ($wordCount >= 20) {
                $marks = $maxMarks * 0.4;
                $feedback = 'Basic answer provided.';
            } else {
                $marks = $maxMarks * 0.2;
                $feedback = 'Answer is too brief.';
            }
        }
        
        // Apply word limit penalty
        if ($wordLimitExceeded) {
            $marks = max(0, $marks * 0.9);
            $feedback .= ' Word limit exceeded.';
        }
        
        // Ensure marks don't exceed maximum
        $marks = min($marks, $maxMarks);
        $marks = round($marks, 2);
        
        return [
            'marks' => $marks,
            'is_correct' => $isCorrect,
            'similarity' => round($similarity, 2),
            'keyword_match_percentage' => round($keywordMatchPercentage, 2),
            'word_count' => $wordCount,
            'word_limit_exceeded' => $wordLimitExceeded,
            'feedback' => $feedback
        ];
    }
    
    /**
     * Extract important keywords from the expected answer
     * Supports both English and Unicode (Hindi, etc.)
     * 
     * @param string $text The text to extract keywords from
     * @return array Array of keywords
     */
    private static function extractKeywords(string $text): array
    {
        // Remove HTML tags
        $text = strip_tags($text);
        
        // Check if text contains Unicode characters (Hindi, etc.)
        $hasUnicode = preg_match('/[\x{0080}-\x{FFFF}]/u', $text);
        
        if ($hasUnicode) {
            // For Unicode text (Hindi, etc.), extract words differently
            // Split by spaces and punctuation, keep words with 2+ characters
            $text = mb_strtolower($text, 'UTF-8');
            
            // Extract words (Unicode word characters, minimum 2 chars)
            preg_match_all('/[\p{L}\p{N}]{2,}/u', $text, $matches);
            $words = $matches[0];
            
            // Remove common Hindi stop words
            $hindiStopWords = [
                'की', 'के', 'को', 'का', 'कि', 'से', 'में', 'पर', 'तथा', 'और', 'या', 'लेकिन',
                'यह', 'वह', 'ये', 'वे', 'इस', 'उस', 'है', 'हैं', 'था', 'थे', 'हो', 'होता',
                'कर', 'करता', 'करते', 'किया', 'किए', 'होना', 'होने', 'होती', 'होते',
                'एक', 'दो', 'तीन', 'चार', 'पांच', 'कुछ', 'कई', 'सभी', 'हर', 'प्रत्येक',
                'नहीं', 'न', 'बिना', 'साथ', 'बाद', 'पहले', 'अब', 'तब', 'कब', 'कहाँ', 'कैसे',
                'क्यों', 'क्या', 'कौन', 'जो', 'जिस', 'जिन', 'जैसे', 'तो', 'तब', 'वहाँ', 'यहाँ'
            ];
            
            // Filter out stop words
            $keywords = array_filter($words, function($word) use ($hindiStopWords) {
                return !in_array($word, $hindiStopWords) && mb_strlen($word, 'UTF-8') >= 2;
            });
        } else {
            // For English text
            $text = strtolower($text);
            
            // Remove common English stop words
            $stopWords = [
                'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with',
                'by', 'from', 'as', 'is', 'was', 'are', 'were', 'been', 'be', 'have', 'has', 'had',
                'do', 'does', 'did', 'will', 'would', 'should', 'could', 'may', 'might', 'must',
                'can', 'this', 'that', 'these', 'those', 'it', 'its', 'they', 'them', 'their',
                'what', 'which', 'who', 'when', 'where', 'why', 'how', 'all', 'each', 'every',
                'some', 'any', 'no', 'not', 'only', 'just', 'also', 'too', 'very', 'more', 'most',
                'much', 'many', 'few', 'little', 'other', 'another', 'such', 'than', 'then', 'there',
                'here', 'about', 'into', 'through', 'during', 'including', 'against', 'among',
                'throughout', 'despite', 'towards', 'upon', 'concerning'
            ];
            
            // Extract words (minimum 3 characters, alphanumeric)
            preg_match_all('/\b[a-z]{3,}\b/i', $text, $matches);
            $words = $matches[0];
            
            // Remove stop words
            $keywords = array_filter($words, function($word) use ($stopWords) {
                return !in_array(strtolower($word), $stopWords);
            });
        }
        
        // Count frequency and get unique keywords
        $wordFreq = array_count_values($keywords);
        
        // Sort by frequency (descending) and get top keywords
        arsort($wordFreq);
        
        // Return top keywords (at least 2 occurrences or top 20)
        $importantKeywords = [];
        $count = 0;
        foreach ($wordFreq as $word => $freq) {
            if ($freq >= 2 || $count < 20) {
                $importantKeywords[] = $word;
                $count++;
            }
        }
        
        // If we don't have enough keywords, include all unique words (but at least 2 chars)
        if (count($importantKeywords) < 5) {
            $importantKeywords = array_unique($keywords);
        }
        
        return array_values($importantKeywords);
    }
    
    /**
     * Calculate percentage of keywords found in student answer
     * Supports both English and Unicode (Hindi, etc.)
     * 
     * @param string $studentAnswer Student's answer
     * @param array $keywords Array of keywords to match
     * @return float Percentage of keywords matched (0-100)
     */
    private static function calculateKeywordMatch(string $studentAnswer, array $keywords): float
    {
        if (empty($keywords)) {
            return 0;
        }
        
        $studentAnswerClean = strip_tags($studentAnswer);
        $matchedKeywords = 0;
        
        // Check if keywords contain Unicode
        $hasUnicode = false;
        foreach ($keywords as $keyword) {
            if (preg_match('/[\x{0080}-\x{FFFF}]/u', $keyword)) {
                $hasUnicode = true;
                break;
            }
        }
        
        if ($hasUnicode) {
            // For Unicode keywords, use Unicode-aware matching
            $studentAnswerLower = mb_strtolower($studentAnswerClean, 'UTF-8');
            
            foreach ($keywords as $keyword) {
                $keywordLower = mb_strtolower($keyword, 'UTF-8');
                // Check if keyword exists in student answer (Unicode-aware)
                if (mb_strpos($studentAnswerLower, $keywordLower, 0, 'UTF-8') !== false) {
                    $matchedKeywords++;
                }
            }
        } else {
            // For English keywords, use regular matching
            $studentAnswerLower = strtolower($studentAnswerClean);
            
            foreach ($keywords as $keyword) {
                $keywordLower = strtolower($keyword);
                // Check if keyword exists in student answer (case-insensitive)
                // Use word boundary for English words
                if (preg_match('/\b' . preg_quote($keywordLower, '/') . '\b/i', $studentAnswerLower)) {
                    $matchedKeywords++;
                }
            }
        }
        
        // Calculate percentage
        $percentage = count($keywords) > 0 ? ($matchedKeywords / count($keywords)) * 100 : 0;
        
        return min(100, $percentage);
    }
}