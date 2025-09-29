<?php
// config.php - configuration used by the other scripts

// Secret key for HMAC cookie signing. CHANGE this to a long random string for production.
define('SECRET_KEY', 'CHANGE_THIS_TO_A_RANDOM_SECRET_KEY_!');

// Cookie settings
define('COOKIE_NAME', 'remember_me');
define('COOKIE_LIFETIME', 60 * 60 * 24 * 30); // 30 days

// Where user data is stored (JSON file)
define('USERS_FILE', __DIR__ . '/users.json');

// Recommended session cookie params
ini_set('session.use_strict_mode', 1);
session_set_cookie_params([
    'lifetime' => 0, // session cookie - browser close clears it
    'path' => '/',
    'domain' => '', // set if needed
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax' // or 'Strict' if you prefer
]);