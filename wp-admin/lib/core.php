<?php
declare(strict_types=1);

const ROLES = [
    'administrator' => ['posts', 'pages', 'media', 'delete', 'menus', 'users', 'settings', 'unfiltered_html'],
    'editor'        => ['posts', 'pages', 'media', 'delete'],
    'author'        => ['posts', 'media'],
];

$CFG = require __DIR__ . '/../config.php';
date_default_timezone_set(setting('timezone') ?: $CFG['timezone']);

function cfg(string $k)
{
    global $CFG;
    return $CFG[$k];
}

function data_path(string $rel = ''): string
{
    $d = cfg('data');
    if (!is_dir($d) && !@mkdir($d, 0700, true)) {
        http_response_code(500);
        exit('Admin data folder is missing or not writable: ' . htmlspecialchars($d));
    }
    if ($rel === '') return $d;
    $p = $d . '/' . $rel;
    $dir = dirname($p);
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    return $p;
}

function read_json(string $file, $default = [])
{
    if (!is_file($file)) return $default;
    $v = json_decode((string)file_get_contents($file), true);
    return is_array($v) ? $v : $default;
}

function write_json(string $file, $value): void
{
    atomic_write($file, json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

// Write via a temp file + rename so a reader never sees half a page.
function atomic_write(string $file, string $text): void
{
    $tmp = $file . '.tmp-' . bin2hex(random_bytes(4));
    if (file_put_contents($tmp, $text, LOCK_EX) === false) throw new RuntimeException("Cannot write $file");
    if (is_file($file)) @chmod($tmp, fileperms($file) & 0777);
    if (!rename($tmp, $file)) {
        @unlink($tmp);
        throw new RuntimeException("Cannot replace $file");
    }
}

function h($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function settings(): array
{
    global $CFG;
    static $s = null;
    if ($s === null) {
        $s = read_json(cfg('data') . '/settings.json') + [
            'blogname' => $CFG['site_name'], 'blogdescription' => '', 'admin_email' => '',
            'timezone' => $CFG['timezone'], 'date_format' => 'F j, Y', 'time_format' => 'g:i a',
            'default_category' => '',
        ];
    }
    return $s;
}

function setting(string $k)
{
    global $CFG;
    if (!isset($CFG)) return null;
    return settings()[$k] ?? null;
}

function fmt_date($ts, bool $time = false): string
{
    if (!$ts) return '—';
    $ts = is_numeric($ts) ? (int)$ts : strtotime((string)$ts);
    return date(setting('date_format') . ($time ? ' \a\t ' . setting('time_format') : ''), $ts);
}

function log_activity(string $what): void
{
    $u = current_user();
    $line = json_encode(['t' => time(), 'user' => $u['login'] ?? '-', 'ip' => client_ip(), 'what' => $what], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    file_put_contents(data_path('activity.log'), $line . "\n", FILE_APPEND | LOCK_EX);
}

function activity(int $n = 20): array
{
    $f = cfg('data') . '/activity.log';
    if (!is_file($f)) return [];
    $lines = array_slice(file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES), -$n);
    return array_reverse(array_filter(array_map(fn($l) => json_decode($l, true), $lines)));
}

function client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? 'cli';
}

// ---------------------------------------------------------------- users

function users(): array
{
    return read_json(cfg('data') . '/users.json');
}

function save_users(array $u): void
{
    ksort($u);
    write_json(data_path('users.json'), $u);
}

function sanitize_login(string $s): string
{
    return strtolower(preg_replace('/[^a-zA-Z0-9._@-]/', '', $s));
}

function user_can(string $cap, ?array $u = null): bool
{
    $u = $u ?? current_user();
    return $u && in_array($cap, ROLES[$u['role']] ?? [], true);
}

function require_cap(string $cap): void
{
    if (!user_can($cap)) {
        http_response_code(403);
        admin_header('Not allowed');
        echo '<div class="wrap"><h1>Sorry, you are not allowed to access this page.</h1></div>';
        admin_footer();
        exit;
    }
}

// ---------------------------------------------------------------- session + auth

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    session_save_path(dirname(data_path('sessions/x')));
    session_name('wpa_session');
    session_set_cookie_params(['lifetime' => 0, 'path' => admin_base(), 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
    ini_set('session.gc_maxlifetime', (string)(14 * 86400));
    ini_set('session.use_strict_mode', '1');
    session_start();
}

function admin_base(): string
{
    $s = $_SERVER['SCRIPT_NAME'] ?? '/wp-admin/index.php';
    return rtrim(dirname($s), '/') . '/';
}

function current_user(): ?array
{
    static $cache = false;
    if ($cache !== false) return $cache;
    $cache = null;
    if (session_status() !== PHP_SESSION_ACTIVE) return null;
    $login = $_SESSION['login'] ?? null;
    $u = $login ? (users()[$login] ?? null) : null;
    $idle = !empty($_SESSION['remember']) ? 14 * 86400 : 8 * 3600;
    // A password change elsewhere logs out every other session.
    if ($u && ($_SESSION['pwv'] ?? '') === substr($u['hash'], -12) && time() - ($_SESSION['seen'] ?? 0) < $idle) {
        $_SESSION['seen'] = time();
        $cache = $u;
    }
    return $cache;
}

function require_login(): array
{
    start_session();
    send_security_headers();
    $u = current_user();
    if (!$u) {
        header('Location: ' . admin_base() . 'login.php?redirect_to=' . rawurlencode($_SERVER['REQUEST_URI'] ?? ''));
        exit;
    }
    return $u;
}

function send_security_headers(): void
{
    header('X-Robots-Tag: noindex, nofollow');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('Cache-Control: no-store');
}

function lockouts(): array
{
    $all = read_json(cfg('data') . '/lockouts.json');
    return array_filter($all, fn($r) => ($r['until'] ?? 0) > time() || ($r['first'] ?? 0) > time() - 900);
}

function login_locked(): int
{
    $r = lockouts()[client_ip()] ?? null;
    return ($r && ($r['until'] ?? 0) > time()) ? $r['until'] - time() : 0;
}

function note_login_failure(): void
{
    $all = lockouts();
    $ip = client_ip();
    $r = $all[$ip] ?? ['n' => 0, 'first' => time(), 'until' => 0];
    $r['n']++;
    if ($r['n'] >= 5) $r['until'] = time() + 900;
    $all[$ip] = $r;
    write_json(data_path('lockouts.json'), $all);
}

function attempt_login(string $login, string $pass, bool $remember): ?string
{
    if ($wait = login_locked()) return 'Too many failed login attempts. Please try again in ' . ceil($wait / 60) . ' minutes.';
    $users = users();
    $login = sanitize_login($login);
    $u = $users[$login] ?? null;
    if (!$u) {
        foreach ($users as $cand) if (strcasecmp($cand['email'], $login) === 0) $u = $cand;
    }
    if (!$u || !password_verify($pass, $u['hash'])) {
        note_login_failure();
        usleep(600000);
        return 'The username or password you entered is incorrect.';
    }
    if (password_needs_rehash($u['hash'], PASSWORD_DEFAULT)) {
        $users[$u['login']]['hash'] = $u['hash'] = password_hash($pass, PASSWORD_DEFAULT);
        save_users($users);
    }
    $all = lockouts();
    unset($all[client_ip()]);
    write_json(data_path('lockouts.json'), $all);
    session_regenerate_id(true);
    $_SESSION = ['login' => $u['login'], 'pwv' => substr($u['hash'], -12), 'seen' => time(), 'remember' => $remember, 'csrf' => bin2hex(random_bytes(16))];
    if ($remember) {
        $p = session_get_cookie_params();
        setcookie(session_name(), session_id(), ['expires' => time() + 14 * 86400] + array_intersect_key($p, array_flip(['path', 'secure', 'httponly', 'samesite'])));
    }
    $users[$u['login']]['last_login'] = time();
    save_users($users);
    return null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_wpnonce" value="' . h(csrf_token()) . '">';
}

function check_csrf(): void
{
    $t = $_POST['_wpnonce'] ?? $_SERVER['HTTP_X_WP_NONCE'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(403);
        exit('The link you followed has expired. Please go back, reload the page and try again.');
    }
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'][] = [$type, $msg];
}

function take_flash(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

function json_out($data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function strong_password(): string
{
    $chars = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$%^&*';
    $p = '';
    for ($i = 0; $i < 20; $i++) $p .= $chars[random_int(0, strlen($chars) - 1)];
    return $p;
}

function gravatar(array $u, int $size = 26): string
{
    $initial = strtoupper(substr($u['display'] ?: $u['login'], 0, 1));
    $hue = hexdec(substr(md5($u['login']), 0, 2)) * 360 / 255;
    return '<span class="avatar" style="width:' . $size . 'px;height:' . $size . 'px;line-height:' . $size . 'px;font-size:' . round($size * .45) . 'px;background:hsl(' . (int)$hue . ',45%,45%)">' . h($initial) . '</span>';
}
