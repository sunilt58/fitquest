<?php
function callOpenAI($prompt) {
    $secretsFile = __DIR__ . '/../config/secrets.php';
    $secrets = file_exists($secretsFile) ? require $secretsFile : [];
    $apiKey  = getenv('OPENAI_API_KEY') ?: ($secrets['OPENAI_API_KEY'] ?? '');
    $url     = 'https://api.openai.com/v1/chat/completions';
    $data    = [
        'model'    => 'gpt-4o-mini',
        'messages' => [['role' => 'user', 'content' => $prompt]],
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST,           true);
    curl_setopt($ch, CURLOPT_HTTPHEADER,     [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    $curlErr  = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($curlErr) {
        error_log('OpenAI request failed: ' . $curlErr);
        return 'AI response unavailable.';
    }

    $result = json_decode($response, true);

    if ($httpCode >= 400 || isset($result['error'])) {
        error_log('OpenAI API error (HTTP ' . $httpCode . '): ' . ($result['error']['message'] ?? $response));
        return 'AI response unavailable.';
    }

    return $result['choices'][0]['message']['content'] ?? 'AI response unavailable.';
}
