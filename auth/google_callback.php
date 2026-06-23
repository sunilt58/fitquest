<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

$clientId     = 'YOUR_GOOGLE_CLIENT_ID';
$clientSecret = 'YOUR_GOOGLE_CLIENT_SECRET';
$redirectUri  = 'http://localhost/fitquest/auth/google_callback.php';

if (!isset($_GET['code'])) { header('Location: /fitquest/auth/login.php'); exit; }

$tokenResponse = file_get_contents('https://oauth2.googleapis.com/token', false,
    stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/x-www-form-urlencoded',
        'content' => http_build_query([
            'code'          => $_GET['code'],
            'client_id'     => $clientId,
            'client_secret' => $clientSecret,
            'redirect_uri'  => $redirectUri,
            'grant_type'    => 'authorization_code',
        ]),
    ]])
);

$tokenData   = json_decode($tokenResponse, true);
$accessToken = $tokenData['access_token'];

$userInfo = json_decode(file_get_contents(
    'https://www.googleapis.com/oauth2/v2/userinfo',
    false,
    stream_context_create(['http' => ['header' => 'Authorization: Bearer ' . $accessToken]])
), true);

$googleId = $userInfo['id'];
$name     = $userInfo['name'];
$email    = $userInfo['email'];
$avatar   = $userInfo['picture'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE google_id = :gid OR email = :email");
$stmt->execute([':gid' => $googleId, ':email' => $email]);
$user = $stmt->fetch();

if ($user) {
    $pdo->prepare("UPDATE users SET google_id=:gid, avatar=:avatar WHERE id=:id")
        ->execute([':gid' => $googleId, ':avatar' => $avatar, ':id' => $user['id']]);
    $userId = $user['id'];
} else {
    $pdo->prepare("INSERT INTO users (name, email, google_id, avatar) VALUES (:name,:email,:gid,:avatar)")
        ->execute([':name' => $name, ':email' => $email, ':gid' => $googleId, ':avatar' => $avatar]);
    $userId = $pdo->lastInsertId();
}

$_SESSION['user_id']     = $userId;
$_SESSION['user_name']   = $name;
$_SESSION['user_email']  = $email;
$_SESSION['user_avatar'] = $avatar;

header('Location: /fitquest/');
exit;
