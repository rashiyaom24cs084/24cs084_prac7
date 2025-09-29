<?php
// functions.php - helper functions
require_once __DIR__ . '/config.php';

function start_secure_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// escape output for HTML
function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function load_users() {
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([]));
    }
    $json = file_get_contents(USERS_FILE);
    $arr = json_decode($json, true);
    return is_array($arr) ? $arr : [];
}

function save_users($users) {
    file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT));
}

function find_user($username) {
    $users = load_users();
    foreach ($users as $u) {
        if (isset($u['username']) && $u['username'] === $username) return $u;
    }
    return null;
}

function register_user($username, $password, $fullName = '') {
    $username = trim($username);
    if ($username === '') return false;
    if (find_user($username)) return false; // already exists

    $users = load_users();
    $users[] = [
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'fullName' => $fullName
    ];
    save_users($users);
    return true;
}

// Build remember cookie value: base64(username|expiry|hmac)
function make_remember_cookie($username) {
    $expiry = time() + COOKIE_LIFETIME;
    $payload = $username . '|' . $expiry;
    $hmac = hash_hmac('sha256', $payload, SECRET_KEY);
    $cookieValue = base64_encode($payload . '|' . $hmac);
    return $cookieValue;
}

function verify_remember_cookie($cookieValue) {
    $decoded = base64_decode($cookieValue, true);
    if ($decoded === false) return false;
    $parts = explode('|', $decoded);
    if (count($parts) !== 3) return false;
    list($username, $expiry, $hmac) = $parts;
    if (!ctype_digit($expiry)) return false;
    if (time() > (int)$expiry) return false;
    $payload = $username . '|' . $expiry;
    $calc = hash_hmac('sha256', $payload, SECRET_KEY);
    if (!hash_equals($calc, $hmac)) return false;
    $user = find_user($username);
    return $user ? $user : false;
}

function login_user($user) {
    start_secure_session();
    session_regenerate_id(true);
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullName'] = isset($user['fullName']) ? $user['fullName'] : $user['username'];
}

function logout_user() {
    start_secure_session();
    // Clear session
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
    // Clear remember cookie
    setcookie(COOKIE_NAME, '', time() - 3600, '/');
}

function current_user() {
    start_secure_session();
    if (!empty($_SESSION['username'])) {
        return [
            'username' => $_SESSION['username'],
            'fullName' => $_SESSION['fullName'] ?? $_SESSION['username']
        ];
    }
    // Try to auto-login via remember cookie
    if (!empty($_COOKIE[COOKIE_NAME])) {
        $user = verify_remember_cookie($_COOKIE[COOKIE_NAME]);
        if ($user) {
            login_user($user);
            return [
                'username' => $user['username'],
                'fullName' => $user['fullName'] ?? $user['username']
            ];
        } else {
            // invalid cookie - clear it
            setcookie(COOKIE_NAME, '', time() - 3600, '/');
        }
    }
    return null;
}