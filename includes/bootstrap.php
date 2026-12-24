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
    $host = (string) $c['host'];
    // Shared hosts often accept only the socket ("localhost") or only TCP ("127.0.0.1"); try the other if refused.
    $hosts = [$host];
    if ($host === 'localhost') {
        $hosts[] = '127.0.0.1';
    } elseif ($host === '127.0.0.1') {
        $hosts[] = 'localhost';
    }
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $lastError = null;
    foreach ($hosts as $tryHost) {
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $tryHost, (int) ($c['port'] ?? 3306), $c['name']);
        try {
            $pdo = new PDO($dsn, $c['user'], $c['pass'], $options);
            break;
        } catch (PDOException $err) {
            $lastError = $err;
            // 2002 = cannot reach the server; anything else (wrong password, unknown database) won't be fixed by another host.
            if ((int) ($err->errorInfo[1] ?? 0) !== 2002 && strpos($err->getMessage(), '[2002]') === false) {
                break;
            }
        }
    }
    if (!$pdo instanceof PDO) {
        error_log('Database connection failed: ' . $lastError->getMessage());
        throw new RuntimeException(database_error_hint($lastError));
    }
    // Keep MySQL times (NOW(), TIMESTAMP columns) in the same zone as PHP (India).
    $pdo->exec("SET time_zone = '+05:30'");
    return $pdo;
}

/** Turn a PDO connection error into a message that says what to fix in config.php. */
function database_error_hint(PDOException $err): string
{
    $msg = $err->getMessage();
    if (strpos($msg, '[1698]') !== false || strpos($msg, "'root'@") !== false) {
        return 'Database login was refused for user "root": on the live server, config.php must use the database user and password you created in the hosting panel (not the XAMPP root user).';
    }
    if (strpos($msg, '[1045]') !== false) {
        return 'Database login was refused: check the database user and password in config.php.';
    }
    if (strpos($msg, '[1049]') !== false) {
        return 'Database not found: check the database name in config.php (it must match the hosting panel exactly).';
    }
    if (strpos($msg, '[1044]') !== false) {
        return 'This database user has no access to the database: in the hosting panel, add the user to the database with All privileges.';
    }
    if (strpos($msg, '[2002]') !== false || strpos($msg, '[2003]') !== false || strpos($msg, '[2005]') !== false) {
        return 'Could not reach the database server: check the database host in config.php (usually "localhost"; some hosts show a different MySQL host name in the panel).';
    }
    return 'Database connection failed: ' . $msg;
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
