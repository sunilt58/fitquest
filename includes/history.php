<?php
require_once 'lang.php';
require_once 'db.php';
requireLogin();

$uid  = currentUser()['id'];
$stmt = $pdo->prepare("SELECT * FROM workouts WHERE user_id = :uid ORDER BY date DESC");
$stmt->execute([':uid' => $uid]);
$workouts = $stmt->fetchAll();

// Group by date for calendar view
$byDate = [];
foreach ($workouts as $w) {
    $byDate[$w['date']][] = $w;
}

$viewMonth = $_GET['month'] ?? date('Y-m');
$monthStart = new DateTime($viewMonth . '-01');
$monthEnd   = (clone $monthStart)->modify('last day of this month');
$firstWeekday = (int) $monthStart->format('w'); // 0=Sun
$daysInMonth  = (int) $monthEnd->format('j');

$prevMonth = (clone $monthStart)->modify('-1 month')->format('Y-m');
$nextMonth = (clone $monthStart)->modify('+1 month')->format('Y-m');
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('app_name'); ?> - <?php echo t('history_title'); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="container">
    <div class="view-header">
        <h2 class="page-title"><?php echo t('history_title'); ?></h2>
        <div class="view-toggle">
            <button class="toggle-btn active" id="listViewBtn" onclick="showView('list')">&#128203; リスト</button>
            <button class="toggle-btn" id="calendarViewBtn" onclick="showView('calendar')">&#128197; カレンダー</button>
        </div>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert success"><?php echo t('deleted_msg'); ?></div>
    <?php endif; ?>

    <!-- LIST VIEW -->
    <div id="listView">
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
                            <a href="edit.php?id=<?php echo $w['id']; ?>" class="btn btn-sm"><?php echo t('btn_edit'); ?></a>
                            <a href="delete.php?id=<?php echo $w['id']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('<?php echo t('confirm_delete'); ?>')"><?php echo t('btn_delete'); ?></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- CALENDAR VIEW -->
    <div id="calendarView" style="display:none;">
        <div class="calendar-nav">
            <a href="?month=<?php echo $prevMonth; ?>" class="btn btn-sm">&larr;</a>
            <span class="calendar-month-label"><?php echo $monthStart->format('Y年n月'); ?></span>
            <a href="?month=<?php echo $nextMonth; ?>" class="btn btn-sm">&rarr;</a>
        </div>

        <div class="calendar-grid">
            <?php foreach (['日','月','火','水','木','金','土'] as $d): ?>
                <div class="calendar-weekday"><?php echo $d; ?></div>
            <?php endforeach; ?>

            <?php for ($i = 0; $i < $firstWeekday; $i++): ?>
                <div class="calendar-cell empty"></div>
            <?php endfor; ?>

            <?php for ($day = 1; $day <= $daysInMonth; $day++):
                $dateStr = $monthStart->format('Y-m') . '-' . str_pad($day, 2, '0', STR_PAD_LEFT);
                $hasWorkout = isset($byDate[$dateStr]);
                $isToday = ($dateStr === date('Y-m-d'));
            ?>
                <div class="calendar-cell <?php echo $hasWorkout ? 'has-workout' : ''; ?> <?php echo $isToday ? 'is-today' : ''; ?>">
                    <span class="calendar-day-num"><?php echo $day; ?></span>
                    <?php if ($hasWorkout): ?>
                        <div class="calendar-dot"></div>
                        <div class="calendar-tooltip">
                            <?php foreach ($byDate[$dateStr] as $w): ?>
                                <div><?php echo htmlspecialchars($w['exercise']); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>

</div>

<script src="main.js"></script>
<script>
function showView(view) {
    document.getElementById('listView').style.display = view === 'list' ? 'block' : 'none';
    document.getElementById('calendarView').style.display = view === 'calendar' ? 'block' : 'none';
    document.getElementById('listViewBtn').classList.toggle('active', view === 'list');
    document.getElementById('calendarViewBtn').classList.toggle('active', view === 'calendar');
}
</script>
</body>
</html>