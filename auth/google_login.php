<?php
require_once __DIR__ . '/../includes/auth.php';

$clientId    = 'YOUR_GOOGLE_CLIENT_ID';
$redirectUri = 'http://localhost/fitquest/auth/google_callback.php';

$url = 'https://accounts.google.com/o/oauth2/auth?' . http_build_query([
    'client_id'     => $clientId,
    'redirect_uri'  => $redirectUri,
    'response_type' => 'code',
    'scope'         => 'openid email profile',
    'access_type'   => 'online',
]);

header('Location: ' . $url);
exit;
