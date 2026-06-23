<?php
require_once __DIR__ . '/../lang/lang.php';
require_once __DIR__ . '/../config/db.php';
if (isLoggedIn()) { header('Location: /fitquest/'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($name) || empty($email) || empty($password)) {
        $error = '全ての項目を入力してください。';
    } elseif ($password !== $confirm) {
        $error = 'パスワードが一致しません。';
    } elseif (strlen($password) < 6) {
        $error = 'パスワードは6文字以上にしてください。';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = 'このメールアドレスは既に登録されています。';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt   = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
            $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hashed]);
            $_SESSION['user_id']    = $pdo->lastInsertId();
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            header('Location: /fitquest/');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitQuest - <?php echo t('register'); ?></title>
    <link rel="stylesheet" href="/fitquest/assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">FitQuest</div>
        <h2 class="auth-title"><?php echo t('register'); ?></h2>

        <?php if ($error): ?>
            <div class="alert danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="/fitquest/auth/register.php" method="POST">
            <div class="form-group">
                <label>名前</label>
                <input type="text" name="name" placeholder="例：田中太郎" required>
            </div>
            <div class="form-group">
                <label>メールアドレス</label>
                <input type="email" name="email" placeholder="example@email.com" required>
            </div>
            <div class="form-group">
                <label>パスワード（6文字以上）</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label>パスワード確認</label>
                <input type="password" name="confirm" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%"><?php echo t('register'); ?></button>
        </form>

        <div class="auth-divider"><span>または</span></div>

        <a href="/fitquest/auth/google_login.php" class="btn-google">
            <svg width="18" height="18" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.35-8.16 2.35-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            Googleでログイン
        </a>

        <p class="auth-link">すでにアカウントをお持ちの方は <a href="/fitquest/auth/login.php"><?php echo t('login'); ?></a></p>
    </div>
</div>
<script src="/fitquest/assets/js/main.js"></script>
</body>
</html>
