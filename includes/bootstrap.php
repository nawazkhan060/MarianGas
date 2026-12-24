<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
date_default_timezone_set('Asia/Kolkata');

$GLOBALS['APP_CONFIG'] = is_file(APP_ROOT . '/config.php') ? require APP_ROOT . '/config.php' : null;

function config_loaded(): bool
{
    return is_array($GLOBALS['APP_CONFIG']);
}

/** Read a config value with dot notation, e.g. config('db.host'). */
function config(string $key, $default = null)
{
    $value = $GLOBALS['APP_CONFIG'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    if (!config_loaded()) {
        throw new RuntimeException('config.php is missing. Copy config.sample.php to config.php and fill it in.');
    }
    $c = config('db');
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], (int) ($c['port'] ?? 3306), $c['name']);
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    // Keep MySQL times (NOW(), TIMESTAMP columns) in the same zone as PHP (India).
    $pdo->exec("SET time_zone = '+05:30'");
    return $pdo;
}

/** HTML-escape for output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Public URL for a stored media path, mirroring marianSafeUrl() in main.js:
 * product/installation images and videos are served from assets/opt/.
 */
function media_url(string $path): string
{
    if (preg_match('#^(products|installations)/#i', $path) && preg_match('#\.(jpe?g|png)$#i', $path)) {
        $path = 'assets/opt/' . $path;
    } elseif (preg_match('#^videos/#i', $path) && preg_match('#\.mp4$#i', $path)) {
        $path = 'assets/opt/' . $path;
    }
    return implode('/', array_map('rawurlencode', explode('/', $path)));
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);
}
