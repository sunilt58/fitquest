<?php
$streak = 0;
date_default_timezone_set('Asia/Tokyo');
if (isLoggedIn()) {
    $uid  = currentUser()['id'];
    $stmt = $pdo->prepare("SELECT DISTINCT date FROM workouts WHERE user_id = :uid ORDER BY date DESC");
    $stmt->execute([':uid' => $uid]);
    $dates = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!empty($dates)) {
        $today      = new DateTime(date('Y-m-d'));
        $mostRecent = new DateTime($dates[0]);
        $diff       = $today->diff($mostRecent)->days;

        if ($diff <= 1) {
            $streak = 1;
            for ($i = 0; $i < count($dates) - 1; $i++) {
                $cur  = new DateTime($dates[$i]);
                $prev = new DateTime($dates[$i + 1]);
                if ($cur->diff($prev)->days === 1) {
                    $streak++;
                } else {
                    break;
                }
            }
        }
    }
}
?>