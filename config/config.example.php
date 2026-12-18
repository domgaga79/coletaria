<?php





define('APP_NAME', 'Coletaria Express');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '');

define('DB_HOST', 'localhost');
define('DB_NAME', 'SEU_BANCO');
define('DB_USER', 'SEU_USUARIO');
define('DB_PASS', 'SUA_SENHA');
define('DB_CHARSET', 'utf8mb4');

define('DEFAULT_TIMEZONE', 'America/Bahia');
date_default_timezone_set(DEFAULT_TIMEZONE);

if (session_status() === PHP_SESSION_NONE) {
    session_name('coletaria_express');
    session_start();
}
