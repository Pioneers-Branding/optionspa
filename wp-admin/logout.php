<?php
require __DIR__ . '/lib/boot.php';
start_session();
if (is_post()) {
    check_csrf();
    log_activity('Logged out');
    $_SESSION = [];
    session_destroy();
}
redirect(admin_base() . 'login.php?loggedout=true');
