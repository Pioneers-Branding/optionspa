<?php
// Server-side account tool (no web access): php wp-admin/cli-user.php add <login> <email> [role] | passwd <login> | list
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$_SERVER['SCRIPT_NAME'] = '/wp-admin/cli-user.php';
require __DIR__ . '/lib/boot.php';
[$cmd, $login, $email, $role] = array_pad(array_slice($argv, 1), 4, null);
$users = users();
if ($cmd === 'list') { foreach ($users as $u) echo "{$u['login']}\t{$u['email']}\t{$u['role']}\n"; exit; }
$login = sanitize_login((string)$login);
if ($cmd === 'add' && $login && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    if (isset($users[$login])) exit("User exists\n");
    $pass = strong_password();
    $users[$login] = ['login' => $login, 'email' => $email, 'display' => $login, 'role' => isset(ROLES[$role]) ? $role : 'administrator', 'hash' => password_hash($pass, PASSWORD_DEFAULT), 'created' => time()];
    save_users($users);
    exit("Created $login ({$users[$login]['role']}). Password: $pass\n");
}
if ($cmd === 'passwd' && isset($users[$login])) {
    $pass = strong_password();
    $users[$login]['hash'] = password_hash($pass, PASSWORD_DEFAULT);
    save_users($users);
    exit("New password for $login: $pass\n");
}
fwrite(STDERR, "usage: php cli-user.php add <login> <email> [administrator|editor|author] | passwd <login> | list\n");
exit(1);
