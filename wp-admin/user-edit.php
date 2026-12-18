<?php
require __DIR__ . '/lib/boot.php';
$me = require_login();
$self = basename($_SERVER['SCRIPT_NAME']) === 'profile.php';
$login = $self ? $me['login'] : (string)($_GET['user'] ?? '');
if (!$self) require_cap('users');
$users = users();
if (!isset($users[$login])) { flash('User not found.', 'error'); redirect('users.php'); }
$u = $users[$login];
$err = '';
if (is_post()) {
    check_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $pass = (string)($_POST['pass1'] ?? '');
    $role = (string)($_POST['role'] ?? $u['role']);
    $admins = array_filter($users, fn($x) => $x['role'] === 'administrator');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
    elseif (array_filter($users, fn($x) => $x['login'] !== $login && strcasecmp($x['email'], $email) === 0)) $err = 'That email address is already used by another user.';
    elseif ($pass !== '' && strlen($pass) < 12) $err = 'The new password must be at least 12 characters.';
    elseif ($pass !== '' && $pass !== (string)($_POST['pass2'] ?? '')) $err = 'The passwords do not match.';
    elseif ($self && $pass !== '' && !password_verify((string)($_POST['current'] ?? ''), $u['hash'])) $err = 'Your current password is incorrect.';
    elseif (!$self && isset(ROLES[$role]) && $u['role'] === 'administrator' && $role !== 'administrator' && count($admins) < 2) $err = 'The last administrator cannot be demoted.';
    else {
        $users[$login]['email'] = $email;
        $users[$login]['display'] = trim((string)($_POST['display'] ?? ''));
        if (!$self && user_can('users') && isset(ROLES[$role])) $users[$login]['role'] = $role;
        if ($pass !== '') $users[$login]['hash'] = password_hash($pass, PASSWORD_DEFAULT);
        save_users($users);
        if ($pass !== '' && $login === $me['login']) $_SESSION['pwv'] = substr($users[$login]['hash'], -12);
        log_activity(($self ? 'Updated own profile' : "Updated user $login") . ($pass !== '' ? ' (password changed)' : ''));
        flash($self ? 'Profile updated.' : 'User updated.');
        redirect($self ? 'profile.php' : 'user-edit.php?user=' . rawurlencode($login));
    }
}
admin_header($self ? 'Profile' : 'Edit User');
?>
<div class="wrap">
<h1><?= $self ? 'Profile' : 'Edit User ' . h($login) ?></h1>
<?php if ($err): ?><?= notice('<strong>Error:</strong> ' . h($err), 'error') ?><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<h2>Name</h2>
<table class="form-table">
<tr><th>Username</th><td><input value="<?= h($login) ?>" disabled class="regular-text"> <span class="description">Usernames cannot be changed.</span></td></tr>
<?php if (!$self): ?><tr><th><label for="role">Role</label></th><td><select name="role" id="role"><?php foreach (array_keys(ROLES) as $r): ?><option value="<?= $r ?>"<?= $u['role'] === $r ? ' selected' : '' ?>><?= ucfirst($r) ?></option><?php endforeach; ?></select></td></tr><?php endif; ?>
<tr><th><label for="display">Name</label></th><td><input name="display" id="display" value="<?= h($u['display']) ?>" class="regular-text"></td></tr>
</table>
<h2>Contact Info</h2>
<table class="form-table"><tr><th><label for="email">Email <span class="description">(required)</span></label></th><td><input type="email" name="email" id="email" value="<?= h($u['email']) ?>" required class="regular-text"></td></tr></table>
<h2>Account Management</h2>
<table class="form-table">
<?php if ($self): ?><tr><th><label for="current">Current Password</label></th><td><input type="password" name="current" id="current" class="regular-text" autocomplete="current-password"><p class="description">Needed only to set a new password.</p></td></tr><?php endif; ?>
<tr><th><label for="pass1">New Password</label></th><td><input type="password" name="pass1" id="pass1" class="regular-text" autocomplete="new-password" minlength="12"></td></tr>
<tr><th><label for="pass2">Repeat New Password</label></th><td><input type="password" name="pass2" id="pass2" class="regular-text" autocomplete="new-password"><p class="description">Changing the password signs this user out everywhere else.</p></td></tr>
</table>
<p class="submit"><button class="button button-primary"><?= $self ? 'Update Profile' : 'Update User' ?></button></p>
</form>
</div>
<?php
admin_footer();
