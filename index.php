<?php
require_once __DIR__ . '/lang/lang.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/streak.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>

<body>

    <?php require_once __DIR__ . '/includes/nav.php'; ?>

    <?php if (!isLoggedIn()): ?>
        <div class="guest-banner">
            &#128274; <?php echo t('guest_notice'); ?>
            <a href="/fitquest/auth/login.php"><?php echo t('login'); ?></a> /
            <a href="/fitquest/auth/register.php"><?php echo t('register'); ?></a>
        </div>
    <?php endif; ?>

    <div class="container">

        <div class="streak-box">
            <span class="streak-fire">&#128293;</span>
            <span class="streak-number"><?php echo $streak; ?></span>
            <span class="streak-label"><?php echo t('day_streak'); ?></span>
        </div>

        <?php if (isset($_GET['saved'])): ?>
            <div class="alert success"><?php echo t('saved_msg'); ?></div>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <div class="card">
                <h2><?php echo t('log_title'); ?></h2>
                <form action="/fitquest/workout/save.php" method="POST">
                    <div class="form-group">
                        <label><?php echo t('label_date'); ?></label>
                        <div class="date-input-wrap">
                            <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>"
                                max="<?php echo date('Y-m-d'); ?>" required>
                            <svg class="date-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="#7f77dd" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><?php echo t('label_exercise'); ?></label>

                        <div class="ep-row">
                            <input type="text" name="exercise" id="exerciseInput" class="ep-text-input"
                                placeholder="<?php echo t('exercise_placeholder'); ?>" autocomplete="off" required>
                            <button type="button" class="ep-arrow-btn" id="epArrowBtn">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <polyline points="6 9 12 15 18 9" />
                                </svg>
                            </button>
                        </div>

                        <div class="ep-suggest-box" id="epSuggestBox"></div>

                        <div class="ep-panel" id="epPanel">
                            <div class="ep-step" id="stepCategory">
                                <div class="ep-cat-grid">
                                    <?php foreach (getExerciseCategories() as $catName => $catData): ?>
                                        <button type="button" class="ep-cat-btn"
                                            data-cat="<?php echo htmlspecialchars($catName); ?>">
                                            <?php echo htmlspecialchars($catName); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="ep-step" id="stepExercise" style="display:none;">
                                <div class="ep-breadcrumb">
                                    <button type="button" class="back-btn" id="backBtn">
                                        &larr; <?php echo t('exercise_back'); ?>
                                    </button>
                                    <span id="catLabel"></span>
                                </div>
                                <div class="ep-list" id="exerciseList"></div>
                            </div>
                        </div>
                    </div>

                    <script>
                        window.categoryData = <?php echo json_encode(
                            array_map(fn($cat) => $cat['items'], getExerciseCategories()),
                            JSON_UNESCAPED_UNICODE
                        ); ?>;
                    </script>

                    <div class="form-row">
                        <div class="form-group">
                            <label><?php echo t('label_sets'); ?></label>
                            <input type="number" name="sets" min="1" max="99" placeholder="3">
                        </div>
                        <div class="form-group">
                            <label><?php echo t('label_reps'); ?></label>
                            <input type="number" name="reps" min="1" max="999" placeholder="10">
                        </div>
                        <div class="form-group">
                            <label><?php echo t('label_weight'); ?></label>
                            <input type="number" name="weight" step="0.5" min="0" placeholder="60">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><?php echo t('btn_save'); ?></button>
                </form>
            </div>
        <?php else: ?>
            <div class="card" style="text-align:center;padding:48px 24px;">
                <div style="font-size:48px;margin-bottom:16px;">&#9876;&#65039;</div>
                <h2 style="margin-bottom:8px;">FitQuest へようこそ</h2>
                <p style="color:#b0b0d0;margin-bottom:24px;">ログインするとトレーニングを記録できます。</p>
                <a href="/fitquest/auth/login.php" class="btn btn-primary"
                    style="margin-right:8px;"><?php echo t('login'); ?></a>
                <a href="/fitquest/auth/register.php" class="btn"><?php echo t('register'); ?></a>
            </div>
        <?php endif; ?>

    </div>

    <script src="/fitquest/assets/js/main.js"></script>
    <?php require_once __DIR__ . '/includes/chatbot.php'; ?>
    <script src="/fitquest/assets/js/chatbot.js"></script>
</body>

</html>