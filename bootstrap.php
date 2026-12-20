<?php
define('BASE_PATH', __DIR__);

spl_autoload_register(function (string $class): void {
    $prefix = 'Lakbay\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
    $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) require $file;
});

require BASE_PATH . '/src/Core/helpers.php';
date_default_timezone_set(Lakbay\Core\Config::get('timezone'));
if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
}
