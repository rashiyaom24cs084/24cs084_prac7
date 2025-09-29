<?php
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if ($username === '' || $password === '') {
    header('Location: login.php?err=' . urlencode('Username and password required.'));
    exit;
}

$user = find_user($username);
if (!$user || !isset($user['password']) || !password_verify($password, $user['password'])) {
    header('Location: login.php?err=' . urlencode('Invalid credentials.'));
    exit;
}

// Successful login
login_user($user);

// handle remember me cookie
if ($remember) {
    $cookieValue = make_remember_cookie($user['username']);
    setcookie(COOKIE_NAME, $cookieValue, time() + COOKIE_LIFETIME, '/', '', 
        isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', true);
}

header('Location: dashboard.php');
exit;