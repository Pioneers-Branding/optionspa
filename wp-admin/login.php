<?php
require __DIR__ . '/lib/boot.php';
start_session();
send_security_headers();
$base = admin_base();
$to = (string)($_REQUEST['redirect_to'] ?? '');
if (!str_starts_with($to, $base) || str_contains($to, '//') || str_contains($to, "\n")) $to = $base . 'index.php';
if (current_user()) redirect($to);
$error = '';
$login = '';
if (is_post()) {
    check_csrf();
    $login = (string)($_POST['log'] ?? '');
    $error = attempt_login($login, (string)($_POST['pwd'] ?? ''), !empty($_POST['rememberme'])) ?? '';
    if ($error === '') {
        log_activity('Logged in');
        redirect($to);
    }
}
$site = setting('blogname');
$logo = is_file(cfg('root') . '/' . cfg('logo')) ? '/' . cfg('logo') : '';
?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Log In ‹ <?= h($site) ?></title>
<link rel="stylesheet" href="<?= h($base) ?>assets/admin.css?v=<?= filemtime(__DIR__ . '/assets/admin.css') ?>">
</head>
<body class="login">
<div id="login">
  <h1><a href="<?= h(rtrim(cfg('site_url'), '/')) ?>/"><?php if ($logo): ?><img src="<?= h($logo) ?>" alt="<?= h($site) ?>"><?php else: ?><span class="login-wordmark"><?= h($site) ?></span><?php endif; ?></a></h1>
  <?php if ($error): ?><div id="login_error" class="notice notice-error"><p><strong>Error:</strong> <?= h($error) ?></p></div><?php endif; ?>
  <?php if (isset($_GET['loggedout'])): ?><div class="notice notice-info message"><p>You are now logged out.</p></div><?php endif; ?>
  <form name="loginform" id="loginform" method="post" action="<?= h($base) ?>login.php">
    <?= csrf_field() ?>
    <p><label for="user_login">Username or Email Address</label>
    <input type="text" name="log" id="user_login" class="input" value="<?= h($login) ?>" autocapitalize="off" autocomplete="username" required autofocus></p>
    <div class="user-pass-wrap"><label for="user_pass">Password</label>
    <div class="wp-pwd"><input type="password" name="pwd" id="user_pass" class="input password-input" autocomplete="current-password" required>
    <button type="button" class="button-show-pw" aria-label="Show password" onclick="var i=document.getElementById('user_pass');i.type=i.type==='password'?'text':'password';this.classList.toggle('on')">👁</button></div></div>
    <p class="forgetmenot"><label><input name="rememberme" type="checkbox" value="1"> Remember Me</label></p>
    <p class="submit"><input type="hidden" name="redirect_to" value="<?= h($to) ?>"><input type="submit" id="wp-submit" class="button button-primary button-large" value="Log In"></p>
  </form>
  <p id="nav"><a href="#" onclick="alert('Ask your site administrator to reset your password from Users in this dashboard.');return false">Lost your password?</a></p>
  <p id="backtoblog"><a href="<?= h(rtrim(cfg('site_url'), '/')) ?>/">&larr; Go to <?= h($site) ?></a></p>
</div>
</body>
</html>
