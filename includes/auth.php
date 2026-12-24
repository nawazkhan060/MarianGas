<?php
/**
 * Admin session, CSRF and email one-time-code login.
 */
require_once __DIR__ . '/bootstrap.php';

const ADMIN_IDLE_SECONDS = 4 * 3600;
const OTP_TTL_MINUTES = 10;
const OTP_MAX_ATTEMPTS = 5;
const OTP_MAX_PER_EMAIL_15MIN = 5;
const OTP_MAX_PER_IP_15MIN = 10;

function admin_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('mg_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function current_admin(): ?string
{
    admin_session_start();
    if (empty($_SESSION['admin_email'])) {
        return null;
    }
    if (time() - (int) ($_SESSION['admin_seen'] ?? 0) > ADMIN_IDLE_SECONDS) {
        admin_logout();
        return null;
    }
    $_SESSION['admin_seen'] = time();
    return $_SESSION['admin_email'];
}

function require_admin(): string
{
    $email = current_admin();
    if ($email === null) {
        header('Location: login.php');
        exit;
    }
    return $email;
}

function admin_logout(): void
{
    admin_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function csrf_token(): string
{
    admin_session_start();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    admin_session_start();
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

function flash(string $message, string $type = 'success'): void
{
    admin_session_start();
    $_SESSION['flash'][] = [$type, $message];
}

function take_flashes(): array
{
    admin_session_start();
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function is_admin_email(string $email): bool
{
    $allowed = array_map('strtolower', array_map('trim', (array) config('admin_emails', [])));
    return in_array(strtolower(trim($email)), $allowed, true);
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

/**
 * Create and email a login code. Returns false when rate-limited.
 * Throws if the email could not be sent.
 */
function send_login_code(string $email): bool
{
    $pdo = db();
    $email = strtolower(trim($email));

    $q = $pdo->prepare('SELECT COUNT(*) FROM admin_otps WHERE email = ? AND created_at > NOW() - INTERVAL 15 MINUTE');
    $q->execute([$email]);
    $byEmail = (int) $q->fetchColumn();
    $q = $pdo->prepare('SELECT COUNT(*) FROM admin_otps WHERE ip = ? AND created_at > NOW() - INTERVAL 15 MINUTE');
    $q->execute([client_ip()]);
    $byIp = (int) $q->fetchColumn();
    if ($byEmail >= OTP_MAX_PER_EMAIL_15MIN || $byIp >= OTP_MAX_PER_IP_15MIN) {
        return false;
    }

    $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $pdo->prepare('UPDATE admin_otps SET used = 1 WHERE email = ? AND used = 0')->execute([$email]);
    $pdo->prepare('INSERT INTO admin_otps (email, ip, code_hash, expires_at) VALUES (?, ?, ?, NOW() + INTERVAL ' . OTP_TTL_MINUTES . ' MINUTE)')
        ->execute([$email, client_ip(), password_hash($code, PASSWORD_DEFAULT)]);

    require_once __DIR__ . '/mailer.php';
    $text = "Your Marian Gas admin login code is: $code\n\nIt expires in " . OTP_TTL_MINUTES . " minutes. If you did not try to log in, you can ignore this email.";
    $html = '<div style="font-family:Arial,sans-serif;font-size:15px;color:#111">'
        . '<p>Your <strong>Marian Gas</strong> admin login code is:</p>'
        . '<p style="font-size:30px;font-weight:bold;letter-spacing:6px;color:#c81e1e">' . $code . '</p>'
        . '<p>It expires in ' . OTP_TTL_MINUTES . ' minutes. If you did not try to log in, you can ignore this email.</p></div>';
    smtp_send($email, 'Your Marian Gas admin login code', $text, $html);
    return true;
}

/** Check a submitted code. On success logs the admin in. */
function verify_login_code(string $email, string $code): bool
{
    $pdo = db();
    $email = strtolower(trim($email));
    $q = $pdo->prepare('SELECT id, code_hash, attempts FROM admin_otps WHERE email = ? AND used = 0 AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
    $q->execute([$email]);
    $otp = $q->fetch();
    if (!$otp || (int) $otp['attempts'] >= OTP_MAX_ATTEMPTS) {
        return false;
    }
    if (!password_verify(preg_replace('/\D/', '', $code), $otp['code_hash'])) {
        $pdo->prepare('UPDATE admin_otps SET attempts = attempts + 1 WHERE id = ?')->execute([$otp['id']]);
        return false;
    }
    $pdo->prepare('UPDATE admin_otps SET used = 1 WHERE id = ?')->execute([$otp['id']]);
    admin_session_start();
    session_regenerate_id(true);
    $_SESSION['admin_email'] = $email;
    $_SESSION['admin_seen'] = time();
    unset($_SESSION['pending_email']);
    return true;
}
