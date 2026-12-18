<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('users');
$err = '';
$v = ['login' => '', 'email' => '', 'display' => '', 'role' => 'editor'];
if (is_post()) {
    check_csrf();
    $v = ['login' => sanitize_login((string)($_POST['user_login'] ?? '')), 'email' => trim((string)($_POST['email'] ?? '')), 'display' => trim((string)($_POST['display'] ?? '')), 'role' => (string)($_POST['role'] ?? 'editor')];
    $pass = (string)($_POST['pass1'] ?? '');
    $users = users();
    if (strlen($v['login']) < 3) $err = 'Please enter a username of at least 3 characters (letters, numbers, . _ - @).';
    elseif (isset($users[$v['login']])) $err = 'Sorry, that username already exists!';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email address.';
    elseif (array_filter($users, fn($u) => strcasecmp($u['email'], $v['email']) === 0)) $err = 'Sorry, that email address is already used!';
    elseif (!isset(ROLES[$v['role']])) $err = 'Pick a role.';
    elseif (strlen($pass) < 12) $err = 'The password must be at least 12 characters.';
    else {
        $users[$v['login']] = $v + ['hash' => password_hash($pass, PASSWORD_DEFAULT), 'created' => time()];
        save_users($users);
        log_activity("Added user {$v['login']} ({$v['role']})");
        flash('New user created. <a href="user-edit.php?user=' . h(rawurlencode($v['login'])) . '">Edit user</a>');
        redirect('users.php');
    }
}
admin_header('Add New User');
?>
<div class="wrap">
<h1>Add New User</h1>
<?php if ($err): ?><?= notice('<strong>Error:</strong> ' . h($err), 'error') ?><?php endif; ?>
<p>Create a brand new user and add them to this site. Share the password with them privately.</p>
<form method="post" class="validate"><?= csrf_field() ?>
<table class="form-table">
<tr><th><label for="user_login">Username <span class="description">(required)</span></label></th><td><input name="user_login" id="user_login" value="<?= h($v['login']) ?>" required autocomplete="off" class="regular-text"></td></tr>
<tr><th><label for="email">Email <span class="description">(required)</span></label></th><td><input type="email" name="email" id="email" value="<?= h($v['email']) ?>" required class="regular-text"></td></tr>
<tr><th><label for="display">Name</label></th><td><input name="display" id="display" value="<?= h($v['display']) ?>" class="regular-text"></td></tr>
<tr><th><label for="pass1">Password</label></th><td><div class="pw-row"><input type="text" name="pass1" id="pass1" value="<?= h(strong_password()) ?>" class="regular-text code" required minlength="12" autocomplete="new-password"> <button type="button" class="button" onclick="document.getElementById('pass1').value=Array.from(crypto.getRandomValues(new Uint8Array(18)),b=>'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%*'[b%62]).join('')">Generate password</button></div><p class="description">At least 12 characters.</p></td></tr>
<tr><th><label for="role">Role</label></th><td><select name="role" id="role"><?php foreach (array_keys(ROLES) as $r): ?><option value="<?= $r ?>"<?= $v['role'] === $r ? ' selected' : '' ?>><?= ucfirst($r) ?></option><?php endforeach; ?></select>
<p class="description"><b>Administrator</b>: everything. <b>Editor</b>: posts, pages, media. <b>Author</b>: posts and media.</p></td></tr>
</table>
<p class="submit"><button class="button button-primary">Add New User</button></p>
</form>
</div>
<?php
admin_footer();
