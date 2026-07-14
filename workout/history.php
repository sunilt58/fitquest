<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
requireLogin();

$uid = currentUser()['id'];

// 全ワークアウト取得
$stmt = $pdo->prepare("SELECT * FROM workouts WHERE user_id = :uid ORDER BY date DESC");
$stmt->execute([':uid' => $uid]);
$workouts = $stmt->fetchAll();

// ── グラフ用データ ──────────────────────────────

// 1. 週ごとのトレーニング回数（直近6週）
$weeklyStmt = $pdo->prepare("
    SELECT YEARWEEK(date, 1) as yw,
           MIN(date) as week_start,
           COUNT(*) as cnt
    FROM workouts
    WHERE user_id = :uid
    GROUP BY YEARWEEK(date, 1)
    ORDER BY yw DESC
    LIMIT 6
");
$weeklyStmt->execute([':uid' => $uid]);
$weeklyRaw = array_reverse($weeklyStmt->fetchAll());

$weeklyLabels = [];
$weeklyCounts = [];
foreach ($weeklyRaw as $row) {
    $weeklyLabels[] = date('M j', strtotime($row['week_start']));
    $weeklyCounts[] = (int) $row['cnt'];
}

// 2. 種目別の重量推移（一番多く記録された種目）
$topExStmt = $pdo->prepare("
    SELECT exercise, COUNT(*) as cnt
    FROM workouts
    WHERE user_id = :uid AND weight IS NOT NULL
    GROUP BY exercise
    ORDER BY cnt DESC
    LIMIT 1
");
$topExStmt->execute([':uid' => $uid]);
$topEx = $topExStmt->fetch();
$topExName = $topEx ? $topEx['exercise'] : null;

$weightLabels = [];
$weightData   = [];
if ($topExName) {
    $wStmt = $pdo->prepare("
        SELECT date, MAX(weight) as max_weight
        FROM workouts
        WHERE user_id = :uid AND exercise = :ex AND weight IS NOT NULL
        GROUP BY date
        ORDER BY date ASC
        LIMIT 10
    ");
    $wStmt->execute([':uid' => $uid, ':ex' => $topExName]);
    foreach ($wStmt->fetchAll() as $row) {
        $weightLabels[] = date('M j', strtotime($row['date']));
        $weightData[]   = (float) $row['max_weight'];
    }
}

// 3. カテゴリー別トレーニング割合
$catMap = [
    'ベンチプレス' => '胸', 'インクラインベンチプレス' => '胸', '腕立て伏せ' => '胸', 'ダンベルフライ' => '胸',
    'Bench Press' => '胸', 'Incline Bench Press' => '胸', 'Push-up' => '胸', 'Dumbbell Fly' => '胸',
    'ショルダープレス' => '肩', 'サイドレイズ' => '肩', 'アーノルドプレス' => '肩',
    'Shoulder Press' => '肩', 'Side Raise' => '肩', 'Arnold Press' => '肩',
    '懸垂' => '背中', 'ラットプルダウン' => '背中', 'デッドリフト' => '背中', 'ベントオーバーロウ' => '背中',
    'Pull-up' => '背中', 'Lat Pulldown' => '背中', 'Deadlift' => '背中', 'Bent-over Row' => '背中',
    'プランク' => '腹', '腹筋' => '腹', 'レッグレイズ' => '腹', 'クランチ' => '腹',
    'Plank' => '腹', 'Sit-up' => '腹', 'Leg Raise' => '腹', 'Crunch' => '腹',
    'バーベルカール' => '腕', 'トライセプスエクステンション' => '腕', 'ハンマーカール' => '腕',
    'Barbell Curl' => '腕', 'Triceps Extension' => '腕', 'Hammer Curl' => '腕',
    'スクワット' => '足', 'レッグプレス' => '足', 'ランジ' => '足', 'カーフレイズ' => '足',
    'Squat' => '足', 'Leg Press' => '足', 'Lunge' => '足', 'Calf Raise' => '足',
    'ランニング' => '有酸素', 'サイクリング' => '有酸素', '縄跳び' => '有酸素', '水泳' => '有酸素',
    'Running' => '有酸素', 'Cycling' => '有酸素', 'Jump Rope' => '有酸素', 'Swimming' => '有酸素',
];

$catCounts = [];
foreach ($workouts as $w) {
    $cat = $catMap[$w['exercise']] ?? 'その他';
    $catCounts[$cat] = ($catCounts[$cat] ?? 0) + 1;
}
arsort($catCounts);

$pieLabels = array_keys($catCounts);
$pieData   = array_values($catCounts);

// サマリー数値
$totalWorkouts = count($workouts);
$thisWeekStmt = $pdo->prepare("
    SELECT COUNT(*) FROM workouts
    WHERE user_id = :uid
    AND YEARWEEK(date,1) = YEARWEEK(CURDATE(),1)
");
$thisWeekStmt->execute([':uid' => $uid]);
$thisWeekCount = (int) $thisWeekStmt->fetchColumn();

$streakStmt = $pdo->prepare("SELECT DISTINCT date FROM workouts WHERE user_id = :uid ORDER BY date DESC");
$streakStmt->execute([':uid' => $uid]);
$dates = $streakStmt->fetchAll(PDO::FETCH_COLUMN);
$bestStreak = 0;
$curStreak  = 0;
for ($i = 0; $i < count($dates) - 1; $i++) {
    $diff = (strtotime($dates[$i]) - strtotime($dates[$i+1])) / 86400;
    if ($diff === 1.0) {
        $curStreak++;
        $bestStreak = max($bestStreak, $curStreak);
    } else {
        $curStreak = 0;
    }
}
$bestStreak += 1;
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

    <!-- サマリーカード -->
    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-label">Total workouts</span>
            <span class="stat-value"><?php echo $totalWorkouts; ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-label">This week</span>
            <span class="stat-value"><?php echo $thisWeekCount; ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Best streak</span>
            <span class="stat-value"><?php echo $bestStreak; ?> days</span>
        </div>
    </div>

    <?php if (!empty($weeklyLabels)): ?>
    <!-- グラフセクション -->
    <div class="card">

        <!-- 1. 週ごとのトレーニング回数 -->
        <h3 class="chart-title">Weekly workout frequency</h3>
        <div class="chart-wrap">
            <canvas id="freqChart" role="img"
                aria-label="Bar chart showing weekly workout count">
            </canvas>
        </div>

        <?php if (!empty($weightData) && $topExName): ?>
        <!-- 2. 重量推移 -->
        <h3 class="chart-title" style="margin-top:28px;">
            Weight progress — <?php echo htmlspecialchars($topExName); ?> (kg)
        </h3>
        <div class="chart-wrap">
            <canvas id="weightChart" role="img"
                aria-label="Line chart showing weight progress">
            </canvas>
        </div>
        <?php endif; ?>

        <?php if (!empty($pieLabels)): ?>
        <!-- 3. 部位別割合 -->
        <h3 class="chart-title" style="margin-top:28px;">Body part distribution</h3>
        <div class="pie-wrap">
            <div class="pie-canvas-wrap">
                <canvas id="pieChart" role="img"
                    aria-label="Doughnut chart showing workout distribution by body part">
                </canvas>
            </div>
            <div class="pie-legend" id="pieLegend"></div>
        </div>
        <?php endif; ?>

    </div>
    <?php endif; ?>

    <!-- 記録の区切り -->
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

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
const isDark     = matchMedia('(prefers-color-scheme: dark)').matches;
const gridColor  = isDark ? '#2c2c2a' : '#e1e0d9';
const textMuted  = isDark ? '#898781' : '#898781';

<?php if (!empty($weeklyLabels)): ?>
new Chart(document.getElementById('freqChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($weeklyLabels); ?>,
        datasets: [{
            label: 'Workouts',
            data: <?php echo json_encode($weeklyCounts); ?>,
            backgroundColor: '#7f77dd',
            borderRadius: 4,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textMuted } },
            y: { grid: { color: gridColor }, ticks: { color: textMuted, stepSize: 1 }, beginAtZero: true }
        }
    }
});
<?php endif; ?>

<?php if (!empty($weightData)): ?>
new Chart(document.getElementById('weightChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($weightLabels); ?>,
        datasets: [{
            label: 'Weight (kg)',
            data: <?php echo json_encode($weightData); ?>,
            borderColor: '#EF9F27',
            backgroundColor: 'rgba(239,159,39,0.08)',
            borderWidth: 2,
            pointBackgroundColor: '#EF9F27',
            pointRadius: 5,
            pointHoverRadius: 7,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: gridColor }, ticks: { color: textMuted } },
            y: {
                grid: { color: gridColor },
                ticks: { color: textMuted, callback: v => v + ' kg' },
                beginAtZero: false
            }
        }
    }
});
<?php endif; ?>

<?php if (!empty($pieLabels)): ?>
const pieColors = ['#7f77dd','#EF9F27','#1baf7a','#e34948','#eda100','#4a3aa7','#e87ba4','#eb6834'];
const pieLabels = <?php echo json_encode($pieLabels); ?>;
const pieData   = <?php echo json_encode($pieData); ?>;
const total     = pieData.reduce((a,b) => a + b, 0);

new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: pieLabels,
        datasets: [{
            data: pieData,
            backgroundColor: pieColors.slice(0, pieLabels.length),
            borderWidth: 2,
            borderColor: isDark ? '#0f0f1a' : '#ffffff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '55%',
        plugins: { legend: { display: false } }
    }
});

const legend = document.getElementById('pieLegend');
pieLabels.forEach((label, i) => {
    const pct = Math.round(pieData[i] / total * 100);
    const row = document.createElement('span');
    row.style.cssText = 'display:flex;align-items:center;gap:6px;font-size:13px;color:var(--text-secondary)';
    row.innerHTML = `<span style="width:10px;height:10px;border-radius:2px;background:${pieColors[i]};flex-shrink:0"></span>${label} ${pct}%`;
    legend.appendChild(row);
});
<?php endif; ?>
</script>

<script src="/fitquest/assets/js/main.js"></script>
<?php require_once __DIR__ . '/../includes/chatbot.php'; ?>
<script src="/fitquest/assets/js/chatbot.js"></script>
</body>
</html>