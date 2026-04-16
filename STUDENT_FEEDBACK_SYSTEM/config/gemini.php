<?php
// config/gemini.php - Gemini AI Configuration

define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent');

/**
 * Classify feedback text using Gemini AI API
 * Returns: 'complaint', 'suggestion', or 'compliment'
 */
function classifyFeedbackWithGemini(string $feedbackText): string {
    $prompt = "You are a feedback classifier for a university department system.
Classify the following student feedback into EXACTLY one of these three categories:
- complaint
- suggestion  
- compliment

Rules:
- complaint: negative experience, problem, issue, dissatisfaction
- suggestion: idea for improvement, recommendation, request for change
- compliment: praise, appreciation, positive experience, thanks

Feedback: \"" . addslashes($feedbackText) . "\"

Respond with ONLY one lowercase word: complaint, suggestion, or compliment. No explanation.";

    $payload = json_encode([
        'contents' => [
            ['parts' => [['text' => $prompt]]]
        ],
        'generationConfig' => [
            'temperature' => 0.1,
            'maxOutputTokens' => 10,
        ]
    ]);

    $ch = curl_init(GEMINI_API_URL . '?key=' . GEMINI_API_KEY);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT        => 15,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) {
        // Fallback: simple keyword-based classification
        return fallbackClassify($feedbackText);
    }

    $data = json_decode($response, true);
    $result = strtolower(trim($data['candidates'][0]['content']['parts'][0]['text'] ?? ''));

    $valid = ['complaint', 'suggestion', 'compliment'];
    return in_array($result, $valid) ? $result : fallbackClassify($feedbackText);
}

/**
 * Rule-based fallback classifier (no API needed)
 */
function fallbackClassify(string $text): string {
    $text = strtolower($text);

    $complaintWords = ['problem', 'issue', 'bad', 'worst', 'terrible', 'poor', 'fail',
                       'complaint', 'broken', 'slow', 'rude', 'unfair', 'wrong', 'error',
                       'disappointed', 'frustrat', 'unacceptable', 'improve', 'fix'];
    $suggestionWords = ['suggest', 'should', 'could', 'recommend', 'would be better',
                        'consider', 'maybe', 'perhaps', 'idea', 'propose', 'add', 'update',
                        'change', 'upgrade', 'need', 'require', 'request'];
    $complimentWords = ['great', 'good', 'excellent', 'amazing', 'awesome', 'thank',
                        'helpful', 'wonderful', 'fantastic', 'love', 'appreciate', 'best',
                        'outstanding', 'impressed', 'satisfied', 'happy', 'glad'];

    $scores = ['complaint' => 0, 'suggestion' => 0, 'compliment' => 0];
    foreach ($complaintWords  as $w) if (str_contains($text, $w)) $scores['complaint']++;
    foreach ($suggestionWords as $w) if (str_contains($text, $w)) $scores['suggestion']++;
    foreach ($complimentWords as $w) if (str_contains($text, $w)) $scores['compliment']++;

    arsort($scores);
    return array_key_first($scores) ?: 'suggestion';
}
?>
