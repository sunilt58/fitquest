<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/OpenAIService.php';
requireLogin();

$uid  = currentUser()['id'];
$stmt = $pdo->prepare(
    "SELECT date, exercise, sets, reps, weight FROM workouts
     WHERE user_id = :uid AND date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
     ORDER BY date ASC"
);
$stmt->execute([':uid' => $uid]);
$workouts = $stmt->fetchAll();

if (empty($workouts)) {
    header('Location: /fitquest/ai/report.php?error=nodata');
    exit;
}

$workoutText = '';
foreach ($workouts as $w) {
    $workoutText .= "- {$w['date']}: {$w['exercise']}";
    if ($w['sets'])   $workoutText .= ", {$w['sets']} sets";
    if ($w['reps'])   $workoutText .= ", {$w['reps']} reps";
    if ($w['weight']) $workoutText .= ", {$w['weight']}kg";
    $workoutText .= "\n";
}

$prompt = "Here is my workout log for this week:\n\n"
        . $workoutText
        . "\nWrite a short RPG-style adventure report (3-4 sentences) summarizing my progress. "
        . "Be encouraging and fun. Give me a fantasy warrior title based on my performance. "
        . "Write it like a chapter in an epic quest story.";

$reportText = callOpenAI($prompt);
$weekStart  = date('Y-m-d', strtotime('monday this week'));

$stmt = $pdo->prepare(
    "INSERT INTO ai_reports (user_id, week_start, report_text) VALUES (:uid, :week_start, :report_text)"
);
$stmt->execute([':uid' => $uid, ':week_start' => $weekStart, ':report_text' => $reportText]);

header('Location: /fitquest/ai/report.php?generated=1');
exit;
