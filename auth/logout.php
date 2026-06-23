<?php
require_once __DIR__ . '/../includes/auth.php';
session_destroy();
header('Location: /fitquest/auth/login.php');
exit;
