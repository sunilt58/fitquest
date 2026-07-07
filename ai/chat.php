<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/OpenAIService.php';

header('Content-Type: application/json');

$input   = json_decode(file_get_contents('php://input'), true);
$message = trim($input['message'] ?? '');

if (empty($message)) {
    echo json_encode(['reply' => 'メッセージを入力してください。']);
    exit;
}

// ログイン中なら直近の記録をコンテキストとして渡す
$context = '';
if (isLoggedIn()) {
    $uid  = currentUser()['id'];
    $stmt = $pdo->prepare(
        "SELECT date, exercise, sets, reps, weight FROM workouts
         WHERE user_id = :uid ORDER BY date DESC LIMIT 10"
    );
    $stmt->execute([':uid' => $uid]);
    $recent = $stmt->fetchAll();

    if (!empty($recent)) {
        $context = "ユーザーの直近のトレーニング記録:\n";
        foreach ($recent as $w) {
            $context .= "- {$w['date']}: {$w['exercise']}";
            if ($w['sets'])   $context .= ", {$w['sets']}セット";
            if ($w['reps'])   $context .= ", {$w['reps']}回";
            if ($w['weight']) $context .= ", {$w['weight']}kg";
            $context .= "\n";
        }
    }
}

$prompt = "あなたはFitQuestというフィットネスアプリ内のAIコーチです。"
        . "フレンドリーで簡潔な口調で、トレーニング・筋トレ・栄養・フォームなどの質問に答えてください。"
        . "回答は3〜5文程度に収めてください。\n\n"
        . $context
        . "\nユーザーの質問: " . $message;

$reply = callOpenAI($prompt);

echo json_encode(['reply' => $reply]);
exit;