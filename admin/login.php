<?php
require_once __DIR__ . '/_layout.php';

if (current_admin() !== null) {
    header('Location: index.php');
    exit;
}

$step = !empty($_SESSION['pending_email']) ? 'code' : 'email';
$error = '';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'send') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } elseif (!is_admin_email($email)) {
                // Same message as success, so the form does not reveal which emails are admins.
                $_SESSION['pending_email'] = $email;
                $step = 'code';
                $notice = 'If this email is allowed to log in, a 6-digit code has been sent to it.';
            } elseif (!send_login_code($email)) {
                $error = 'Too many codes were requested. Please wait 15 minutes and try again.';
            } else {
                $_SESSION['pending_email'] = $email;
                $step = 'code';
                $notice = 'A 6-digit code has been sent to ' . $email . '. Check your inbox (and spam folder).';
            }
        } elseif ($action === 'verify' && !empty($_SESSION['pending_email'])) {
            if (verify_login_code($_SESSION['pending_email'], (string) ($_POST['code'] ?? ''))) {
                header('Location: index.php');
                exit;
            }
            $step = 'code';
            $error = 'That code is wrong or has expired. Check the latest email, or request a new code.';
        } elseif ($action === 'restart') {
            unset($_SESSION['pending_email']);
            $step = 'email';
        }
    } catch (Throwable $err) {
        error_log('Login error: ' . $err->getMessage());
        $error = 'The login code could not be sent: ' . $err->getMessage();
    }
}

admin_header('Log in');
?>
<div class="card admin-auth-card shadow-sm border-0">
  <div class="card-body p-4 p-md-5">
    <div class="text-center mb-4">
      <img src="../logo.png" alt="Marian Gas" style="height:56px" class="mb-3">
      <h1 class="h4 fw-bold mb-1">Admin Login</h1>
      <p class="text-muted small mb-0">Marian Gas Parts &amp; Solutions</p>
    </div>

    <?php if ($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <?php if ($notice): ?><div class="alert alert-success small"><?= e($notice) ?></div><?php endif; ?>

    <?php if ($step === 'email'): ?>
      <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="send">
        <label class="form-label fw-semibold" for="email">Email address</label>
        <input class="form-control form-control-lg mb-3" type="email" id="email" name="email" required autofocus autocomplete="email" placeholder="you@example.com">
        <button class="btn btn-danger btn-lg w-100" data-submit-label="Sending code… please wait"><i class="bi bi-envelope-paper"></i> Send login code</button>
        <p class="text-muted small mt-3 mb-0">We'll email you a 6-digit code. No password needed.</p>
      </form>
    <?php else: ?>
      <form method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="verify">
        <label class="form-label fw-semibold" for="code">6-digit code sent to <?= e($_SESSION['pending_email']) ?></label>
        <input class="form-control form-control-lg text-center mb-3 otp-input" id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" pattern="[0-9 ]*" required autofocus placeholder="••••••">
        <button class="btn btn-danger btn-lg w-100" data-submit-label="Checking code…"><i class="bi bi-shield-lock"></i> Log in</button>
      </form>
      <form method="post" class="mt-3 d-flex justify-content-between">
        <?= csrf_field() ?>
        <button class="btn btn-link btn-sm p-0" name="action" value="restart" data-submit-label="Please wait…">Use a different email</button>
        <input type="hidden" name="email" value="<?= e($_SESSION['pending_email']) ?>">
        <button class="btn btn-link btn-sm p-0" name="action" value="send" data-submit-label="Sending new code…">Send a new code</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php
admin_footer();
