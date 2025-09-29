<?php
require_once __DIR__ . '/functions.php';
logout_user();
// redirect to login
header('Location: login.php');
exit;