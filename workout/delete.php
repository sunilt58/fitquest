<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$uid = currentUser()['id'];
if (isset($_GET['id'])) {
    $id   = (int) $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM workouts WHERE id = :id AND user_id = :uid");
    $stmt->execute([':id' => $id, ':uid' => $uid]);
}

header('Location: /fitquest/workout/history.php?deleted=1');
exit;
