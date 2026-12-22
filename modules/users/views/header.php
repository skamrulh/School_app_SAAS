<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'One School Gateway') ?> — One School Gateway</title>
    <meta name="description" content="Smart school management platform — fees, payments, attendance, and real-time tracking for students and parents.">
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .page-wrapper { min-height: 100vh; }
    </style>
</head>
<body class="page-wrapper">

<header class="site-header">
    <div class="container">
        <a href="/" class="brand">
            <span class="brand-logo">OS</span>
            <span>One School Gateway</span>
        </a>
        <nav class="main-nav">
            <a href="#">Features</a>
            <a href="#">How it Works</a>
            <a href="#">Gateways</a>
            <a href="#tracking">Track Payment</a>
        </nav>
        <div class="header-actions">
            <?php if (!empty($user)): ?>
                <a href="/users/logout" class="btn btn-sm btn-outline">Sign out</a>
            <?php else: ?>
                <a href="/users/login" class="btn btn-sm btn-ghost">Sign in</a>
                <a href="#" class="btn btn-sm btn-primary">Get Started</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php if (!empty($flash)): ?>
<div class="container" style="margin-bottom: 18px;">
    <div class="auth-error"><?= htmlspecialchars($flash) ?></div>
</div>
<?php endif; ?>
