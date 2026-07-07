<?php
function callGemini($prompt) {
    $secretsFile = __DIR__ . '/../config/secrets.php';
    $secrets = file_exists($secretsFile) ? require $secretsFile : [];
    $apiKey  = getenv('GEMINI_API_KEY') ?: ($secrets['GEMINI_API_KEY'] ?? '');
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;
    $data = ['contents' => [['parts' => [['text' => $prompt]]]]];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST,           true);
    curl_setopt($ch, CURLOPT_HTTPHEADER,     ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS,     json_encode($data));
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'AI response unavailable.';
}
