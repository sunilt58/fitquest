<?php
function callGemini($prompt) {
    $secretsFile = __DIR__ . '/../config/secrets.php';
    $secrets = file_exists($secretsFile) ? require $secretsFile : [];
    $apiKey  = getenv('GEMINI_API_KEY') ?: ($secrets['GEMINI_API_KEY'] ?? '');
    $url     = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=' . $apiKey;
    $data    = ['contents' => [['parts' => [['text' => $prompt]]]]];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST,           true);
    curl_setopt($ch, CURLOPT_HTTPHEADER,     ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS,     json_encode($data));
    $response = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($curlErr) {
        error_log('Gemini request failed: ' . $curlErr);
        return 'AI response unavailable.';
    }

    $result = json_decode($response, true);

    if ($httpCode >= 400 || isset($result['error'])) {
        error_log('Gemini API error (HTTP ' . $httpCode . '): ' . ($result['error']['message'] ?? $response));
        return 'AI response unavailable.';
    }

    return $result['candidates'][0]['content']['parts'][0]['text'] ?? 'AI response unavailable.';
}
