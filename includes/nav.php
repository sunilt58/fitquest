<?php
$langNames = [
    'ja' => ['flag' => '&#127991;', 'name' => '日本語'],
    'en' => ['flag' => '&#127988;', 'name' => 'English'],
    'zh' => ['flag' => '&#127464;&#127475;', 'name' => '中文'],
    'ne' => ['flag' => '&#127475;&#127477;', 'name' => 'नेपाली'],
    'vi' => ['flag' => '&#127483;&#127475;', 'name' => 'Tiếng Việt'],
    'bn' => ['flag' => '&#127463;&#127465;', 'name' => 'বাংলা'],
    'mn' => ['flag' => '&#127474;&#127475;', 'name' => 'Монгол'],
    'si' => ['flag' => '&#127473;&#127472;', 'name' => 'සිංහල'],
    'my' => ['flag' => '&#127474;&#127474;', 'name' => 'မြန်မာ'],
];
$user = currentUser();
?>
<nav class="navbar">
    <a href="/fitquest/" class="logo">FitQuest</a>

    <div class="nav-links">
        <a href="/fitquest/"                  class="nav-link"><?php echo t('nav_home'); ?></a>
        <a href="/fitquest/workout/history.php" class="nav-link"><?php echo t('nav_history'); ?></a>
        <a href="/fitquest/ai/report.php"     class="nav-link"><?php echo t('nav_report'); ?></a>
        <a href="/fitquest/ai/story.php"      class="nav-link"><?php echo t('nav_story'); ?></a>

        <!-- Language switcher -->
        <div class="lang-wrap">
            <div class="lang-trigger" id="langTrigger" onclick="toggleLang()">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 24 24" fill="none" stroke="#7f77dd"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10
                             15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                </svg>
                <?php echo $langNames[$lang]['name'] ?? '日本語'; ?>
                <span class="chevron">&#9660;</span>
            </div>
            <div class="lang-dropdown" id="langDropdown">
                <div class="lang-dropdown-header">言語を選択</div>
                <?php foreach ($langNames as $code => $info): ?>
                <a href="?lang=<?php echo $code; ?>" class="lang-item <?php echo ($lang === $code) ? 'active' : ''; ?>">
                    <span class="flag"><?php echo $info['flag']; ?></span>
                    <span class="lang-name"><?php echo $info['name']; ?></span>
                    <?php if ($lang === $code): ?><span class="check">&#10003;</span><?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- User area -->
        <?php if (isLoggedIn()): ?>
            <div class="user-menu">
                <?php if ($user['avatar']): ?>
                    <img src="<?php echo htmlspecialchars($user['avatar']); ?>" class="user-avatar" alt="avatar">
                <?php else: ?>
                    <div class="user-initials"><?php echo strtoupper(mb_substr($user['name'], 0, 1)); ?></div>
                <?php endif; ?>
                <span class="user-name"><?php echo htmlspecialchars($user['name']); ?></span>
                <a href="/fitquest/auth/logout.php" class="btn-logout"><?php echo t('logout'); ?></a>
            </div>
        <?php else: ?>
            <a href="/fitquest/auth/login.php"    class="btn btn-sm"><?php echo t('login'); ?></a>
            <a href="/fitquest/auth/register.php" class="btn btn-primary btn-sm"><?php echo t('register'); ?></a>
        <?php endif; ?>
    </div>
</nav>
