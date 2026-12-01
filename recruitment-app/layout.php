<?php
function layoutStart(string $title, ?array $user = null): void
{
    global $config;
    $activeNav = match ($title) {
        'Recruitment overview' => 'recruitment',
        'Create an opportunity', 'Edit opportunity' => 'job',
        'Admin accounts' => 'accounts',
        'Activity log' => 'audit',
        'Change password' => 'password',
        default => '',
    };
    $notice = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    ?>
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | Myanmar GSS Admin</title>
        <link rel="icon" href="assets/favicon.ico">
        <link rel="stylesheet" href="assets/bootstrap.min.css">
        <link rel="stylesheet" href="assets/admin.css">
        <link rel="stylesheet" href="assets/bootstrap-icons-1.13.2/bootstrap-icons.css">
        <script src="assets/admin.js" defer></script>
    </head>

    <body>
        <?php if ($user): ?>
            <aside class="sidebar"><a class="brand" href="index.php"><img src="assets/logo.png" alt="Myanmar GSS"><span>Myanmar
                        GSS<small>RECRUITMENT</small></span></a>
                <nav aria-label="Admin navigation"><a href="index.php" class="nav-link" <?= $activeNav === 'recruitment' ? 'aria-current="page"' : '' ?>><i class="bi bi-grid me-2" aria-hidden="true"></i> Recruitment</a><a href="job.php" class="nav-link" <?= $activeNav === 'job' ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i> Create a job</a><?php if ($user['role'] === 'owner'): ?><a
                            href="accounts.php" class="nav-link" <?= $activeNav === 'accounts' ? 'aria-current="page"' : '' ?>><i class="bi bi-person me-2" aria-hidden="true"></i> Admin
                            accounts</a><a href="audit.php" class="nav-link" <?= $activeNav === 'audit' ? 'aria-current="page"' : '' ?>><i class="bi bi-clock me-2" aria-hidden="true"></i> Activity
                            log</a><?php endif ?><a href="password.php" class="nav-link" <?= $activeNav === 'password' ? 'aria-current="page"' : '' ?>><i class="bi bi-key me-2" aria-hidden="true"></i> Change password</a><a href="<?= e($config['public_url']) ?>/recruitment" target="_blank"
                        rel="noopener"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i> View public website</a></nav>
                <div class="sidebar-bottom">
                    <strong><?= e($user['username']) ?></strong><small><?= e(ucfirst($user['role'])) ?></small>
                    <form method="post" action="logout.php"><?php csrfField(); ?><button
                            class="btn btn-outline-light w-60 mt-3 d-block ms-auto">Sign out</button></form>
                </div>
            </aside>
        <?php endif ?>
        <main class="<?= $user ? 'workspace' : 'login-shell' ?>">
            <header class="topbar"><span class="eyebrow">MYANMAR GSS ·
                    <?= e(strtoupper($config['environment'])) ?></span><?php if ($user): ?>
                <?php endif ?>
            </header>
            <div class="page-content">
                <h1><?= e($title) ?></h1>
                <?php if ($notice): ?>
                    <div class="alert alert-success" role="status"><?= e($notice) ?></div><?php endif ?>
            <?php }
function layoutEnd(): void
{
    echo '</div></main></body></html>';
}
function errorAlert(string $error): void
{
    if ($error !== '') {
        echo '<div class="alert alert-danger" role="alert">' . e($error) . '</div>';
    }
}
