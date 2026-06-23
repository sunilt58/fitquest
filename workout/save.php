<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid      = currentUser()['id'];
    $date     = $_POST['date'];
    $exercise = trim($_POST['exercise']);
    $sets     = $_POST['sets']   ?: null;
    $reps     = $_POST['reps']   ?: null;
    $weight   = $_POST['weight'] ?: null;

    $stmt = $pdo->prepare(
        "INSERT INTO workouts (user_id, date, exercise, sets, reps, weight)
         VALUES (:uid, :date, :exercise, :sets, :reps, :weight)"
    );
    $stmt->execute([
        ':uid'      => $uid,
        ':date'     => $date,
        ':exercise' => $exercise,
        ':sets'     => $sets,
        ':reps'     => $reps,
        ':weight'   => $weight,
    ]);
}

header('Location: /fitquest/?saved=1');
exit;
