<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$uid = currentUser()['id'];
$stmt = $pdo->prepare("SELECT * FROM ai_reports WHERE user_id = :uid ORDER BY created_at DESC LIMIT 1");
$stmt->execute([':uid' => $uid]);
$report = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?> - <?php echo t('report_title'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="container">

        <?php if (isset($_GET['generated'])): ?>
            <div class="alert success"><?php echo t('generated_msg'); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert danger"><?php echo t('no_data_msg'); ?></div>
        <?php endif; ?>

        <div class="report-header">
            <h2 class="page-title"><?php echo t('report_title'); ?></h2>
            <a href="/fitquest/ai/generate.php" class="btn btn-primary"><?php echo t('btn_generate'); ?></a>
        </div>

        <?php if ($report): ?>
            <div class="report-card">
                <div class="report-week"><?php echo t('week_of') . date('Y年n月j日', strtotime($report['week_start'])); ?>
                </div>
                <div class="report-text"><?php echo nl2br(htmlspecialchars($report['report_text'])); ?></div>
                <div class="report-footer">
                    <a href="/fitquest/ai/story.php" class="btn"><?php echo t('btn_view_story'); ?></a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert info"><?php echo t('no_report'); ?></div>
        <?php endif; ?>

    </div>

    <script src="/fitquest/assets/js/main.js"></script>
    <?php require_once __DIR__ . '/../includes/chatbot.php'; ?>
    <script src="/fitquest/assets/js/chatbot.js"></script>
</body>

</html>