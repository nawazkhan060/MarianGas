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
                $notice = 'sent';
            } elseif (!send_login_code($email)) {
                $error = 'Too many codes were requested. Please wait 15 minutes and try again.';
            } else {
                $_SESSION['pending_email'] = $email;
                $step = 'code';
                $notice = 'sent';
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
$pending = (string) ($_SESSION['pending_email'] ?? '');
?>
<div class="auth-split">
  <section class="auth-brand">
    <div class="d-flex align-items-center gap-2">
      <span class="brand-mark"><img src="../logo.png" alt=""></span>
      <span class="lh-sm"><span class="d-block brand-name">Marian Gas</span><span class="d-block brand-sub">Parts &amp; Solutions</span></span>
    </div>
    <div>
      <h2 class="mb-3">Manage your catalog, installations and videos in one place.</h2>
      <p class="lead mb-4">Every change you save here shows on the website instantly.</p>
      <div class="auth-feature"><i class="bi bi-box-seam"></i> Add products with photos &amp; descriptions</div>
      <div class="auth-feature"><i class="bi bi-gear-wide-connected"></i> Showcase new installations &amp; site videos</div>
      <div class="auth-feature"><i class="bi bi-shield-lock"></i> Secure, password-free email login</div>
    </div>
    <div class="small text-white-50">&copy; <?= date('Y') ?> Marian Gas Parts &amp; Solutions, Nagpur</div>
  </section>

  <section class="auth-form-side">
    <div class="auth-card">
      <span class="auth-logo"><img src="../logo.png" alt="Marian Gas"></span>

      <?php if ($step === 'email'): ?>
        <h1 class="auth-title">Welcome back</h1>
        <p class="text-muted mb-4">Enter your email and we'll send you a 6-digit login code.</p>
        <?php if ($error): ?><div class="alert alert-danger auth-alert"><i class="bi bi-exclamation-circle-fill"></i><div><?= e($error) ?></div></div><?php endif; ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="send">
          <label class="form-label" for="email">Email address</label>
          <div class="input-icon mb-3">
            <i class="bi bi-envelope"></i>
            <input class="form-control auth-input" type="email" id="email" name="email" required autofocus autocomplete="email" placeholder="you@example.com">
          </div>
          <button class="btn btn-danger btn-auth w-100" data-submit-label="Sending code… please wait">Send login code <i class="bi bi-arrow-right ms-1"></i></button>
        </form>
        <p class="text-muted small mt-4 mb-0"><i class="bi bi-info-circle me-1"></i>No password needed. Only approved admin emails can log in.</p>
      <?php else: ?>
        <h1 class="auth-title">Check your email</h1>
        <p class="text-muted mb-2">If this is an admin account, we've sent a 6-digit code to:</p>
        <div class="sent-to mb-4"><i class="bi bi-envelope-check text-danger"></i><?= e($pending) ?></div>
        <?php if ($error): ?><div class="alert alert-danger auth-alert"><i class="bi bi-exclamation-circle-fill"></i><div><?= e($error) ?></div></div><?php endif; ?>
        <?php if ($notice): ?><div class="alert alert-success auth-alert"><i class="bi bi-send-check-fill"></i><div>Code sent. It expires in 10 minutes — check your spam folder if you don't see it.</div></div><?php endif; ?>
        <form method="post" id="otpForm" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="verify">
          <input type="hidden" name="code" id="otpValue">
          <label class="form-label">Login code</label>
          <div class="otp-boxes mb-4" data-otp>
            <?php for ($i = 0; $i < 6; $i++): ?>
              <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" aria-label="Digit <?= $i + 1 ?>" <?= $i === 0 ? 'autocomplete="one-time-code" autofocus' : 'autocomplete="off"' ?>>
            <?php endfor; ?>
          </div>
          <button class="btn btn-danger btn-auth w-100" data-submit-label="Checking code…"><i class="bi bi-shield-lock me-1"></i> Log in</button>
        </form>
        <form method="post" class="mt-4 d-flex justify-content-between align-items-center">
          <?= csrf_field() ?>
          <input type="hidden" name="email" value="<?= e($pending) ?>">
          <button class="btn btn-link btn-sm p-0 text-decoration-none text-muted" name="action" value="restart" data-submit-label="Please wait…"><i class="bi bi-arrow-left me-1"></i>Different email</button>
          <button class="btn btn-link btn-sm p-0 text-decoration-none" name="action" value="send" data-submit-label="Sending new code…"><i class="bi bi-arrow-clockwise me-1"></i>Send a new code</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
</div>
<?php
admin_footer();
