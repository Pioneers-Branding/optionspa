<?php
require __DIR__ . '/lib/boot.php';
$me = require_login();
require_cap('users');
$users = users();
if (is_post()) {
    check_csrf();
    $login = (string)($_POST['user'] ?? '');
    if (($_POST['action'] ?? '') === 'delete' && isset($users[$login])) {
        $admins = array_filter($users, fn($u) => $u['role'] === 'administrator');
        if ($login === $me['login']) flash('You cannot delete your own account.', 'error');
        elseif ($users[$login]['role'] === 'administrator' && count($admins) < 2) flash('The last administrator cannot be deleted.', 'error');
        else {
            unset($users[$login]);
            save_users($users);
            log_activity("Deleted user $login");
            flash('User deleted.');
        }
    }
    redirect('users.php');
}
$role = (string)($_GET['role'] ?? '');
$list = array_filter($users, fn($u) => $role === '' || $u['role'] === $role);
admin_header('Users');
?>
<div class="wrap">
<h1 class="wp-heading-inline">Users</h1>
<a href="user-new.php" class="page-title-action">Add New User</a>
<hr class="wp-header-end">
<ul class="subsubsub"><li><a href="users.php"<?= $role === '' ? ' class="current"' : '' ?>>All <span class="count">(<?= count($users) ?>)</span></a></li>
<?php foreach (array_keys(ROLES) as $r): $n = count(array_filter($users, fn($u) => $u['role'] === $r)); if (!$n) continue; ?> | <li><a href="users.php?role=<?= $r ?>"<?= $role === $r ? ' class="current"' : '' ?>><?= ucfirst($r) ?> <span class="count">(<?= $n ?>)</span></a></li><?php endforeach; ?></ul>
<table class="wp-list-table widefat fixed striped users">
<thead><tr><th class="column-username">Username</th><th>Name</th><th>Email</th><th>Role</th><th>Last login</th></tr></thead>
<tbody>
<?php foreach ($list as $u): ?>
<tr><td class="username has-row-actions"><?= gravatar($u, 32) ?> <strong><a href="user-edit.php?user=<?= h(rawurlencode($u['login'])) ?>"><?= h($u['login']) ?></a></strong>
  <div class="row-actions"><span><a href="user-edit.php?user=<?= h(rawurlencode($u['login'])) ?>">Edit</a></span><?php if ($u['login'] !== $me['login']): ?> | <span class="delete"><form method="post" class="inline" onsubmit="return confirm('Delete <?= h($u['login']) ?>? They will no longer be able to log in.')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="user" value="<?= h($u['login']) ?>"><button class="link-button">Delete</button></form></span><?php endif; ?></div></td>
  <td><?= h($u['display']) ?></td><td><a href="mailto:<?= h($u['email']) ?>"><?= h($u['email']) ?></a></td><td><?= h(ucfirst($u['role'])) ?></td><td><?= !empty($u['last_login']) ? h(fmt_date($u['last_login'], true)) : 'Never' ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php
admin_footer();
