<?php
declare(strict_types=1);

function icon(string $name): string
{
    $p = [
        'dashboard' => 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z',
        'posts'     => 'M16 3l5 5-3 1-4 4 1 4-2 2-4-4-5 5-1-1 5-5-4-4 2-2 4 1 4-4z',
        'media'     => 'M4 5h16v14H4zM6 17h12l-4-5-3 4-2-2z M8.5 9.5a1.5 1.5 0 1 0 0 .01',
        'pages'     => 'M6 2h9l5 5v15H6zM14 3v5h5M9 12h8M9 16h8',
        'appearance'=> 'M18 3l3 3-9 9-3-3zM8 13l3 3c0 3-3 5-7 5 1-1 1-3 1-4 0-2 1-4 3-4z',
        'users'     => 'M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm8 0a3 3 0 1 0 0-6M2 21c0-4 3-7 7-7s7 3 7 7zm15-7c3 0 5 3 5 7h-4',
        'tools'     => 'M21 7a5 5 0 0 1-7 4l-8 8-3-3 8-8a5 5 0 0 1 6-6l-3 3 1 2 2 1z',
        'settings'  => 'M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0M14 4v4M8 10v4M16 16v4',
        'seo'       => 'M10 4a6 6 0 1 0 0 12 6 6 0 0 0 0-12zm5 11l6 6M7 11l2 2 4-4',
        'home'      => 'M3 11l9-8 9 8v10h-6v-6H9v6H3z',
        'plus'      => 'M12 4v16M4 12h16',
    ][$name] ?? '';
    $fill = in_array($name, ['dashboard', 'posts', 'home'], true);
    return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" ' . ($fill ? 'fill="currentColor"' : 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"') . '><path d="' . $p . '"/></svg>';
}

function admin_menu(): array
{
    $draftCount = count(drafts());
    return [
        ['index.php', 'Dashboard', 'dashboard', null, [['index.php', 'Home'], ['tools.php?page=health', 'Site Health']]],
        ['edit.php', 'Posts', 'posts', 'posts', [['edit.php', 'All Posts'], ['post-new.php', 'Add New Post'], ['edit-tags.php', 'Categories']]],
        ['upload.php', 'Media', 'media', 'media', [['upload.php', 'Library'], ['media-new.php', 'Add New Media File']]],
        ['edit.php?post_type=page', 'Pages', 'pages', 'pages', [['edit.php?post_type=page', 'All Pages'], ['seo.php', 'SEO Overview']]],
        ['nav-menus.php', 'Appearance', 'appearance', 'menus', [['nav-menus.php', 'Menus']]],
        ['users.php', 'Users', 'users', 'users', [['users.php', 'All Users'], ['user-new.php', 'Add New User'], ['profile.php', 'Profile']]],
        ['profile.php', 'Profile', 'users', '!users', []],
        ['tools.php', 'Tools', 'tools', 'pages', [['tools.php', 'Activity Log'], ['tools.php?page=health', 'Site Health'], ['tools.php?page=trash', 'Trash']]],
        ['options-general.php', 'Settings', 'settings', 'settings', [['options-general.php', 'General'], ['options-general.php?tab=writing', 'Writing'], ['options-general.php?tab=permalinks', 'Permalinks']]],
    ];
}

function current_screen(): string
{
    $s = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $q = [];
    foreach (['post_type', 'page', 'tab'] as $k) if (isset($_GET[$k]) && is_string($_GET[$k])) $q[] = $k . '=' . $_GET[$k];
    return $s . ($q ? '?' . implode('&', $q) : '');
}

function admin_header(string $title, string $bodyClass = ''): void
{
    $u = current_user();
    $screen = current_screen();
    $base = admin_base();
    $site = setting('blogname');
    ?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= h($title) ?> ‹ <?= h($site) ?> — Admin</title>
<link rel="stylesheet" href="<?= h($base) ?>assets/admin.css?v=<?= filemtime(__DIR__ . '/../assets/admin.css') ?>">
<script>window.WPA = {base: <?= json_encode($base) ?>, nonce: <?= json_encode(csrf_token()) ?>, site: <?= json_encode(rtrim(cfg('site_url'), '/') . '/') ?>};</script>
<script src="<?= h($base) ?>assets/admin.js?v=<?= filemtime(__DIR__ . '/../assets/admin.js') ?>" defer></script>
</head>
<body class="wp-admin <?= h($bodyClass) ?>">
<div id="wpadminbar">
  <button class="ab-menu-toggle" type="button" aria-label="Menu" onclick="document.body.classList.toggle('menu-open')">☰</button>
  <a class="ab-item ab-wp" href="<?= h($base) ?>index.php" title="Dashboard"><span class="wp-logo"><?= h(strtoupper(substr($site, 0, 1))) ?></span></a>
  <a class="ab-item" href="<?= h(rtrim(cfg('site_url'), '/')) ?>/" target="_blank" rel="noopener"><?= icon('home') ?> <span class="ab-label"><?= h($site) ?></span></a>
  <?php if (user_can('posts')): ?>
  <div class="ab-drop"><a class="ab-item" href="<?= h($base) ?>post-new.php"><?= icon('plus') ?> <span class="ab-label">New</span></a>
    <div class="ab-sub"><a href="<?= h($base) ?>post-new.php">Post</a><?php if (user_can('media')): ?><a href="<?= h($base) ?>media-new.php">Media</a><?php endif; ?><?php if (user_can('users')): ?><a href="<?= h($base) ?>user-new.php">User</a><?php endif; ?></div>
  </div>
  <?php endif; ?>
  <div class="ab-drop ab-account"><a class="ab-item" href="<?= h($base) ?>profile.php">Howdy, <?= h($u['display'] ?: $u['login']) ?> <?= gravatar($u, 18) ?></a>
    <div class="ab-sub"><div class="ab-user"><?= gravatar($u, 64) ?><b><?= h($u['display'] ?: $u['login']) ?></b><span><?= h($u['login']) ?></span></div>
      <a href="<?= h($base) ?>profile.php">Edit Profile</a>
      <form method="post" action="<?= h($base) ?>logout.php"><?= csrf_field() ?><button type="submit">Log Out</button></form></div>
  </div>
</div>
<div id="adminmenuwrap"><ul id="adminmenu">
<?php foreach (admin_menu() as [$href, $label, $ico, $cap, $subs]):
    if ($cap !== null && ($cap[0] === '!' ? user_can(substr($cap, 1)) : !user_can($cap))) continue;
    $hrefs = array_merge([$href], array_column($subs, 0));
    $active = in_array($screen, $hrefs, true) || ($href === 'edit.php' && in_array($screen, ['post.php', 'post-new.php'], true) && ($_GET['post_type'] ?? '') !== 'page' && !page_is_page())
        || ($href === 'edit.php?post_type=page' && page_is_page()) || ($href === 'upload.php' && $screen === 'media.php') || ($href === 'users.php' && $screen === 'user-edit.php');
    ?>
  <li class="menu-top<?= $active ? ' current' : '' ?>"><a href="<?= h($base . $href) ?>"><?= icon($ico) ?><span><?= h($label) ?></span></a>
  <?php if ($subs): ?><ul class="submenu"><?php foreach ($subs as [$sh, $sl]): ?><li<?= $screen === $sh ? ' class="current"' : '' ?>><a href="<?= h($base . $sh) ?>"><?= h($sl) ?></a></li><?php endforeach; ?></ul><?php endif; ?>
  </li>
<?php endforeach; ?>
  <li class="collapse"><button type="button" onclick="document.body.classList.toggle('folded')"><span>◀</span> Collapse menu</button></li>
</ul></div>
<div id="wpcontent"><div id="wpbody-content">
<?php foreach (take_flash() as [$type, $msg]): ?><div class="notice notice-<?= h($type) ?> is-dismissible"><p><?= $msg ?></p><button type="button" class="notice-dismiss" onclick="this.parentNode.remove()" aria-label="Dismiss"></button></div><?php endforeach;
}

// Post edit screens for a page file highlight "Pages" in the menu.
function page_is_page(): bool
{
    return ($GLOBALS['__editing_type'] ?? '') === 'page';
}

function admin_footer(): void
{
    ?>
<div class="clear"></div></div>
<div id="wpfooter"><p class="alignleft">Thank you for creating with <?= h(setting('blogname')) ?>.</p><p class="alignright">Site Admin</p></div>
</div>
</body>
</html>
<?php
}

function notice(string $msg, string $type = 'success'): string
{
    return '<div class="notice notice-' . h($type) . '"><p>' . $msg . '</p></div>';
}

function paginate(int $total, int $per, int $page, string $baseUrl): string
{
    $pages = max(1, (int)ceil($total / $per));
    $sep = str_contains($baseUrl, '?') ? '&' : '?';
    $link = fn($p, $t, $on) => $on ? '<a class="button" href="' . h($baseUrl . $sep . 'paged=' . $p) . '">' . $t . '</a>' : '<span class="button disabled">' . $t . '</span>';
    return '<div class="tablenav-pages"><span class="displaying-num">' . $total . ' item' . ($total === 1 ? '' : 's') . '</span>'
        . ($pages > 1 ? ' ' . $link(1, '«', $page > 1) . $link($page - 1, '‹', $page > 1) . ' <span class="paging-input">' . $page . ' of ' . $pages . '</span> ' . $link($page + 1, '›', $page < $pages) . $link($pages, '»', $page < $pages) : '') . '</div>';
}
