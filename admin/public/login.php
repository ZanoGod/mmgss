<?php

declare(strict_types=1);
require (getenv('MMGSS_APP_PATH') ?: __DIR__ . '/../../recruitment-app') . '/auth.php';
require (getenv('MMGSS_APP_PATH') ?: __DIR__ . '/../../recruitment-app') . '/layout.php';
if (currentAdmin()) {
    redirect('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try {
        if (login(substr(post('username'), 0, 64), is_string($_POST['password'] ?? null) ? $_POST['password'] : '')) {
            redirect('index.php');
        }
        $error = 'Invalid username or password.';
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}
layoutStart('');
?>
<div class="login-card card">
    <svg class="login-ribbon" viewBox="0 0 330 130" fill="none" aria-hidden="true" focusable="false">
        <path d="M0 0H330V124C226 141 159 46 0 0Z" fill="#f0dfe1" />
        <path d="M76 0H330V105C232 121 189 41 76 0Z" fill="#dfb8bc" />
        <path d="M164 0H330V85C247 89 233 29 164 0Z" fill="#c58c92" />
    </svg>
    <div class="login-brand">
        <img class="login-logo" src="assets/logo.png" alt="Myanmar GSS">
        <p class="eyebrow">RECRUITMENT ADMINISTRATION</p>
    </div>
    <h2 class="login-title">Welcome to Myanmar GSS</h2>
    <!-- <h2>Sign in to your workspace</h2> -->
    <!-- <p class="text-secondary">Manage opportunities.</p> -->
    <?php errorAlert($error);
    if (get('expired')): ?>
        <div class="alert alert-info">Your session ended. Please sign in again.</div><?php endif ?>
    <form method="post">
        <?php csrfField(); ?>
        <div class="login-field">
            <label class="form-label" for="username">Username</label>
            <div class="login-input">
                <i class="bi bi-person login-input-icon" aria-hidden="true"></i>
                <input class="form-control" id="username" name="username" required maxlength="64"
                    autocomplete="username" value="<?= e(post('username')) ?>">
            </div>
        </div>
        <label class="form-label" for="password">Password</label>
        <div class="password-wrapper">
            <i class="bi bi-lock login-input-icon" aria-hidden="true"></i>
            <input class="form-control" id="password" name="password" type="password"
                autocomplete="current-password"
                required>

            <button type="button"
                class="password-toggle"
                id="togglePassword"
                aria-label="Show password"
                aria-pressed="false"
                aria-controls="password">
                <i class="bi bi-eye-slash" aria-hidden="true"></i>
            </button>
        </div>
        <button type="submit" class="btn btn-primary login-submit">
            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
            Sign in
        </button>
    </form>
    <!-- <p class="small text-secondary mt-4 mb-0">Authorized staff only.</p> -->
</div>
<?php layoutEnd(); ?>
