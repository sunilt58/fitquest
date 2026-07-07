<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$uid = currentUser()['id'];
$stmt = $pdo->prepare("SELECT * FROM ai_reports WHERE user_id = :uid ORDER BY week_start ASC");
$stmt->execute([':uid' => $uid]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?> - <?php echo t('story_title'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/../includes/nav.php'; ?>

    <div class="container">
        <div class="story-header">
            <h2 class="page-title"><?php echo t('story_title'); ?></h2>
            <p class="story-subtitle"><?php echo t('story_subtitle'); ?></p>
        </div>

        <?php if (empty($reports)): ?>
            <div class="alert info"><?php echo t('no_story'); ?></div>
        <?php else: ?>
            <?php $chapter = 1;
            foreach ($reports as $r): ?>
                <div class="chapter-card">
                    <div class="chapter-label"><?php echo t('chapter') . $chapter . t('chapter_suffix'); ?></div>
                    <div class="chapter-week"><?php echo t('week_of') . date('Y年n月j日', strtotime($r['week_start'])); ?></div>
                    <div class="chapter-text"><?php echo nl2br(htmlspecialchars($r['report_text'])); ?></div>
                </div>
                <?php $chapter++; endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="/fitquest/assets/js/main.js"></script>
    <?php require_once __DIR__ . '/../includes/chatbot.php'; ?>
    <script src="/fitquest/assets/js/chatbot.js"></script>
</body>

</html>