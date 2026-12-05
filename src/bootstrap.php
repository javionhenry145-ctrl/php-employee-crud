<?php

declare(strict_types=1);

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}

require_once BASE_PATH . '/src/helpers.php';

load_env(BASE_PATH . '/.env');

date_default_timezone_set((string) env('APP_TIMEZONE', 'UTC'));

$appEnvironment = (string) env('APP_ENV', 'production');

if ($appEnvironment === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('employee_crud_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => str_starts_with((string) env('APP_URL', ''), 'https://'),
    ]);
    session_start();
}

require_once BASE_PATH . '/src/Database.php';
require_once BASE_PATH . '/src/EmployeeRepository.php';
