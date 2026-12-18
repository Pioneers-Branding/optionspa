<?php
require __DIR__ . '/lib/boot.php';
require_login();
$page = in_array($_GET['page'] ?? '', ['health', 'trash'], true) ? $_GET['page'] : 'log';
if ($page !== 'health') require_cap('pages');

if (is_post() && $page === 'trash') {
    check_csrf();
    require_cap('delete');
    $id = (string)($_POST['id'] ?? '');
    try {
        if (($_POST['action'] ?? '') === 'restore') { restore_trash($id); flash('Item restored from the Trash.'); }
        elseif (($_POST['action'] ?? '') === 'delete') { delete_trash($id); flash('Item permanently deleted.'); }
    } catch (Throwable $e) {
        flash(h($e->getMessage()), 'error');
    }
    redirect('tools.php?page=trash');
}
if (is_post() && $page === 'health') {
    check_csrf();
    site_index(true);
    flash('Page list rebuilt from the site files.');
    redirect('tools.php?page=health');
}

$titles = ['log' => 'Activity Log', 'health' => 'Site Health', 'trash' => 'Trash'];
admin_header($titles[$page]);
?>
<div class="wrap">
<h1><?= $titles[$page] ?></h1>
<nav class="nav-tab-wrapper"><a href="tools.php" class="nav-tab<?= $page === 'log' ? ' nav-tab-active' : '' ?>">Activity Log</a><a href="tools.php?page=health" class="nav-tab<?= $page === 'health' ? ' nav-tab-active' : '' ?>">Site Health</a><a href="tools.php?page=trash" class="nav-tab<?= $page === 'trash' ? ' nav-tab-active' : '' ?>">Trash</a></nav>
<?php if ($page === 'log'): ?>
<p>Every change made from this dashboard, newest first. Each saved page also keeps its earlier versions under Revisions.</p>
<table class="wp-list-table widefat fixed striped"><thead><tr><th style="width:190px">When</th><th style="width:130px">User</th><th>What</th><th style="width:130px">IP</th></tr></thead><tbody>
<?php foreach (activity(300) as $a): ?><tr><td><?= h(fmt_date($a['t'], true)) ?></td><td><?= h($a['user']) ?></td><td><?= h($a['what']) ?></td><td><code><?= h($a['ip']) ?></code></td></tr><?php endforeach; ?>
</tbody></table>
<?php elseif ($page === 'health'): $checks = health_checks(); $bad = array_filter($checks, fn($c) => !$c['ok']); ?>
<div class="health-summary health <?= $bad ? 'health-warn' : 'health-good' ?>"><span class="health-ring"></span><div><b><?= $bad ? 'Should be improved' : 'Good' ?></b><p><?= count($checks) - count($bad) ?> of <?= count($checks) ?> checks passed.</p></div></div>
<?php if ($bad): ?><h2><?= count($bad) ?> item<?= count($bad) > 1 ? 's' : '' ?> to look at</h2><?php endif; ?>
<div class="health-check-accordion">
<?php foreach ($checks as $c): ?><details class="hc hc-<?= h($c['sev']) ?>"<?= $c['ok'] ? '' : ' open' ?>><summary><span class="hc-title"><?= h($c['label']) ?></span><span class="badge"><?= $c['ok'] ? 'Passed' : ucfirst($c['sev']) ?></span></summary><?php if (!$c['ok']): ?><p><?= h($c['fix']) ?></p><?php endif; ?></details><?php endforeach; ?>
</div>
<h2>Info</h2>
<table class="widefat striped health-info"><tbody>
<tr><td>Site address</td><td><?= h(cfg('site_url')) ?></td></tr>
<tr><td>Pages and posts</td><td><?= count(site_index()) ?></td></tr>
<tr><td>PHP version</td><td><?= h(PHP_VERSION) ?></td></tr>
<tr><td>Upload limit</td><td><?= h(ini_get('upload_max_filesize')) ?> (dashboard limit 20 MB)</td></tr>
<tr><td>Server time</td><td><?= h(date('c')) ?></td></tr>
<tr><td>Admin data folder</td><td><code><?= h(cfg('data')) ?></code></td></tr>
</tbody></table>
<form method="post"><?= csrf_field() ?><p><button class="button">Rebuild page list</button> <span class="description">If a page edited outside the dashboard looks out of date here.</span></p></form>
<?php else: $items = trash_items(); ?>
<p>Trashed pages and posts are off the site, the blog list and the sitemap. Restore puts all of that back.</p>
<table class="wp-list-table widefat fixed striped"><thead><tr><th>Title</th><th>Address</th><th>Type</th><th>Trashed</th><th></th></tr></thead><tbody>
<?php if (!$items): ?><tr class="no-items"><td colspan="5">No items found in the Trash.</td></tr><?php endif; ?>
<?php foreach ($items as $t): ?><tr><td><strong><?= h($t['title']) ?></strong></td><td><code>/<?= h($t['slug']) ?></code></td><td><?= h(ucfirst($t['type'] ?? 'page')) ?></td><td><?= h(fmt_date($t['time'], true)) ?> by <?= h($t['user']) ?></td>
<td><?php if (user_can('delete')): ?><form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= h($t['id']) ?>"><button class="button" name="action" value="restore">Restore</button> <button class="button-link delete" name="action" value="delete" onclick="return confirm('Delete permanently? This cannot be undone.')">Delete Permanently</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php endif; ?>
</div>
<?php
admin_footer();
