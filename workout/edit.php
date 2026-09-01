<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$uid = currentUser()['id'];
$id = (int) ($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE workouts SET date=:date, exercise=:exercise,
         sets=:sets, reps=:reps, weight=:weight
         WHERE id=:id AND user_id=:uid"
    );
    $stmt->execute([
        ':date' => $_POST['date'],
        ':exercise' => $_POST['exercise'],
        ':sets' => $_POST['sets'] ?: null,
        ':reps' => $_POST['reps'] ?: null,
        ':weight' => $_POST['weight'] ?: null,
        ':id' => $id,
        ':uid' => $uid,
    ]);
    header('Location: /fitquest/workout/history.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM workouts WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $id, ':uid' => $uid]);
$w = $stmt->fetch();
if (!$w) {
    header('Location: /fitquest/workout/history.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?> - <?php echo t('edit_title'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="container">
        <h2 class="page-title"><?php echo t('edit_title'); ?></h2>
        <div class="card">
            <form action="/fitquest/workout/edit.php?id=<?php echo $id; ?>" method="POST">
                <div class="form-group">
                    <label><?php echo t('label_date'); ?></label>
                    <input type="date" name="date" value="<?php echo htmlspecialchars($w['date']); ?>" required>
                </div>
                <div class="form-group">
                    <label><?php echo t('label_exercise'); ?></label>
                    <input type="text" name="exercise" value="<?php echo htmlspecialchars($w['exercise']); ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label><?php echo t('label_sets'); ?></label>
                        <input type="number" name="sets" value="<?php echo htmlspecialchars($w['sets'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label><?php echo t('label_reps'); ?></label>
                        <input type="number" name="reps" value="<?php echo htmlspecialchars($w['reps'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label><?php echo t('label_weight'); ?></label>
                        <input type="number" name="weight" step="0.5"
                            value="<?php echo htmlspecialchars($w['weight'] ?? ''); ?>">
                    </div>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn btn-primary"><?php echo t('btn_update'); ?></button>
                    <a href="/fitquest/workout/" class="btn"><?php echo t('btn_cancel'); ?></a>
                </div>
            </form>
        </div>
    </div>

    <script src="/fitquest/assets/js/main.js"></script>
    <?php require_once __DIR__ . '/../includes/chatbot.php'; ?>
    <script src="/fitquest/assets/js/chatbot.js"></script>
</body>

</html>