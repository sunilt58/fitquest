<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$uid = currentUser()['id'];
$stmt = $pdo->prepare("SELECT * FROM workouts WHERE user_id = :uid ORDER BY date DESC");
$stmt->execute([':uid' => $uid]);
$workouts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?> - <?php echo t('history_title'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="container">
        <h2 class="page-title"><?php echo t('history_title'); ?></h2>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="alert success"><?php echo t('deleted_msg'); ?></div>
        <?php endif; ?>

        <?php if (empty($workouts)): ?>
            <div class="alert info"><?php echo t('no_workouts'); ?></div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="workout-table">
                    <thead>
                        <tr>
                            <th><?php echo t('th_date'); ?></th>
                            <th><?php echo t('th_exercise'); ?></th>
                            <th><?php echo t('th_sets'); ?></th>
                            <th><?php echo t('th_reps'); ?></th>
                            <th><?php echo t('th_weight'); ?></th>
                            <th><?php echo t('th_actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($workouts as $w): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($w['date']); ?></td>
                                <td><?php echo htmlspecialchars($w['exercise']); ?></td>
                                <td><?php echo htmlspecialchars($w['sets'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($w['reps'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($w['weight'] ?? '-'); ?></td>
                                <td class="action-cell">
                                    <a href="/fitquest/workout/edit.php?id=<?php echo $w['id']; ?>"
                                        class="btn btn-sm"><?php echo t('btn_edit'); ?></a>
                                    <a href="/fitquest/workout/delete.php?id=<?php echo $w['id']; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('<?php echo t('confirm_delete'); ?>')"><?php echo t('btn_delete'); ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="/fitquest/assets/js/main.js"></script>
    <?php require_once __DIR__ . '/../includes/chatbot.php'; ?>
    <script src="/fitquest/assets/js/chatbot.js"></script>
</body>

</html>