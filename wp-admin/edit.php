<?php
require __DIR__ . '/lib/boot.php';
require_login();
$type = ($_GET['post_type'] ?? '') === 'page' ? 'page' : 'post';
require_cap($type === 'page' ? 'pages' : 'posts');
$self = 'edit.php' . ($type === 'page' ? '?post_type=page' : '');
$amp = $type === 'page' ? '&' : '?';

if (is_post()) {
    check_csrf();
    require_cap('delete');
    $files = array_filter((array)($_POST['post'] ?? []), 'is_string');
    $done = 0;
    try {
        if (($_POST['action'] ?? '') === 'trash') {
            foreach ($files as $rel) if (valid_page_rel($rel)) { trash_page($rel); $done++; }
        } elseif (($_POST['action'] ?? '') === 'delete_draft') {
            foreach ($files as $id) { delete_draft($id); $done++; }
        }
        flash($done . ' item' . ($done === 1 ? '' : 's') . ' moved to the Trash. <a href="tools.php?page=trash">Undo</a>');
    } catch (Throwable $e) {
        flash(h($e->getMessage()), 'error');
    }
    redirect($self);
}

$status = (string)($_GET['post_status'] ?? 'all');
$q = trim((string)($_GET['s'] ?? ''));
$cat = (string)($_GET['cat'] ?? '');
$orderby = ($_GET['orderby'] ?? 'date') === 'title' ? 'title' : 'date';
$order = ($_GET['order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
$paged = max(1, (int)($_GET['paged'] ?? 1));
$per = 20;

$index = site_index();
$live = array_filter($index, fn($p) => $p['type'] === $type);
$rows = [];
foreach ($live as $rel => $p) {
    $rows[] = ['kind' => 'live', 'id' => $rel, 'title' => $p['h1'] ?: $p['title'], 'seo' => $p['title'], 'desc' => $p['desc'], 'slug' => $p['slug'],
        'date' => $p['published'] ?: date('c', $p['mtime']), 'status' => 'Published', 'cat' => $p['section'], 'noindex' => $p['noindex'], 'words' => $p['words']];
}
$counts = ['all' => count($rows), 'publish' => count($rows)];
if ($type === 'post') {
    $sched = scheduled_posts();
    $drafts = drafts();
    foreach ($sched as $s) $rows[] = ['kind' => 'scheduled', 'id' => $s['slug'], 'title' => $s['title'], 'seo' => $s['metaTitle'] ?? '', 'desc' => $s['metaDescription'] ?? '', 'slug' => $s['slug'], 'date' => $s['publishAt'], 'status' => 'Scheduled', 'cat' => '', 'noindex' => false, 'words' => 0];
    foreach ($drafts as $d) $rows[] = ['kind' => 'draft', 'id' => $d['id'], 'title' => $d['title'] ?: '(no title)', 'seo' => $d['seo_title'] ?? '', 'desc' => $d['desc'] ?? '', 'slug' => $d['slug'] ?? '', 'date' => date('c', $d['modified']), 'status' => 'Draft', 'cat' => categories()[$d['category'] ?? '']['name'] ?? '', 'noindex' => false, 'words' => str_word_count(strip_tags($d['body'] ?? ''))];
    $counts = ['all' => count($rows), 'publish' => count($live), 'future' => count($sched), 'draft' => count($drafts)];
}
$rows = array_filter($rows, function ($r) use ($status, $q, $cat) {
    if ($status === 'publish' && $r['kind'] !== 'live') return false;
    if ($status === 'future' && $r['kind'] !== 'scheduled') return false;
    if ($status === 'draft' && $r['kind'] !== 'draft') return false;
    if ($q !== '' && stripos($r['title'] . ' ' . $r['slug'] . ' ' . $r['seo'], $q) === false) return false;
    if ($cat !== '' && strcasecmp($r['cat'], $cat) !== 0) return false;
    return true;
});
usort($rows, fn($a, $b) => ($orderby === 'title' ? strcasecmp($a['title'], $b['title']) : strcmp($a['date'], $b['date'])) * ($order === 'asc' ? 1 : -1));
$total = count($rows);
$rows = array_slice($rows, ($paged - 1) * $per, $per);
$cats = $type === 'post' ? array_unique(array_filter(array_column($live, 'section'))) : [];
sort($cats);
$listUrl = $self . $amp . http_build_query(array_filter(['post_status' => $status === 'all' ? '' : $status, 's' => $q, 'cat' => $cat, 'orderby' => $orderby === 'date' ? '' : $orderby, 'order' => $order === 'desc' ? '' : $order]));
$sortLink = function (string $col, string $label) use ($self, $amp, $orderby, $order, $status, $q) {
    $next = ($orderby === $col && $order === 'asc') ? 'desc' : 'asc';
    $cls = $orderby === $col ? "sorted $order" : 'sortable desc';
    return '<th class="manage-column column-' . $col . ' ' . $cls . '"><a href="' . h($self . $amp . http_build_query(array_filter(['orderby' => $col, 'order' => $next, 'post_status' => $status === 'all' ? '' : $status, 's' => $q]))) . '"><span>' . $label . '</span><span class="sorting-indicator"></span></a></th>';
};

admin_header($type === 'page' ? 'Pages' : 'Posts');
?>
<div class="wrap">
<h1 class="wp-heading-inline"><?= $type === 'page' ? 'Pages' : 'Posts' ?></h1>
<?php if ($type === 'post'): ?><a href="post-new.php" class="page-title-action">Add New Post</a><?php endif; ?>
<?php if ($q !== ''): ?><span class="subtitle">Search results for: <strong><?= h($q) ?></strong></span><?php endif; ?>
<hr class="wp-header-end">
<ul class="subsubsub">
<?php
$labels = ['all' => 'All', 'publish' => 'Published', 'future' => 'Scheduled', 'draft' => 'Drafts'];
$links = [];
foreach ($counts as $k => $n) $links[] = '<li><a href="' . h($self . ($k === 'all' ? '' : $amp . 'post_status=' . $k)) . '"' . ($status === $k ? ' class="current"' : '') . '>' . $labels[$k] . ' <span class="count">(' . $n . ')</span></a>';
echo implode(' |</li>', $links) . '</li>';
if (user_can('delete')) echo ' | <li><a href="tools.php?page=trash">Trash <span class="count">(' . count(array_filter(trash_items(), fn($t) => ($t['type'] ?? 'page') === $type)) . ')</span></a></li>';
?>
</ul>
<form method="get" class="search-form">
  <?php if ($type === 'page'): ?><input type="hidden" name="post_type" value="page"><?php endif; ?>
  <?php if ($status !== 'all'): ?><input type="hidden" name="post_status" value="<?= h($status) ?>"><?php endif; ?>
  <p class="search-box"><label class="screen-reader-text" for="post-search-input">Search</label><input type="search" id="post-search-input" name="s" value="<?= h($q) ?>"> <button class="button">Search <?= $type === 'page' ? 'Pages' : 'Posts' ?></button></p>
</form>
<form method="post" id="posts-filter">
<?= csrf_field() ?>
<div class="tablenav top">
  <?php if (user_can('delete')): ?>
  <div class="alignleft actions bulkactions"><select name="action"><option value="">Bulk actions</option><option value="<?= $status === 'draft' ? 'delete_draft' : 'trash' ?>"><?= $status === 'draft' ? 'Delete' : 'Move to Trash' ?></option></select> <button class="button" onclick="return this.form.action.value && confirm('Apply to the selected items?')">Apply</button></div>
  <?php endif; ?>
  <?php if ($cats): ?>
  <div class="alignleft actions"><select onchange="location='<?= h($self . $amp) ?>cat='+encodeURIComponent(this.value)"><option value="">All Categories</option><?php foreach ($cats as $c): ?><option<?= strcasecmp($c, $cat) === 0 ? ' selected' : '' ?>><?= h($c) ?></option><?php endforeach; ?></select></div>
  <?php endif; ?>
  <?= paginate($total, $per, $paged, $listUrl) ?>
</div>
<table class="wp-list-table widefat fixed striped">
<thead><tr><td class="manage-column column-cb check-column"><input type="checkbox" onclick="document.querySelectorAll('.cb-item').forEach(c=>c.checked=this.checked)"></td>
<?= $sortLink('title', 'Title') ?>
<?php if ($type === 'post'): ?><th class="column-categories">Categories</th><?php else: ?><th class="column-url">Address</th><?php endif; ?>
<th class="column-seo">SEO</th>
<?= $sortLink('date', 'Date') ?></tr></thead>
<tbody>
<?php if (!$rows): ?><tr class="no-items"><td colspan="5">No <?= $type === 'page' ? 'pages' : 'posts' ?> found.</td></tr><?php endif; ?>
<?php foreach ($rows as $r):
    $editUrl = match ($r['kind']) { 'live' => 'post.php?post=' . rawurlencode($r['id']), 'scheduled' => 'post.php?scheduled=' . rawurlencode($r['id']), default => 'post.php?draft=' . rawurlencode($r['id']) };
    $view = $r['kind'] === 'live' ? page_url($r['id']) : '';
    $len = mb_strlen($r['seo']); $dlen = mb_strlen($r['desc']);
    $score = ($r['seo'] !== '' && $len <= 65 ? 1 : 0) + ($dlen >= 70 && $dlen <= 165 ? 1 : 0) + ($r['noindex'] ? -2 : 0);
    ?>
<tr>
  <th class="check-column"><input type="checkbox" class="cb-item" name="post[]" value="<?= h($r['id']) ?>"></th>
  <td class="title column-title has-row-actions"><strong><a class="row-title" href="<?= h($editUrl) ?>"><?= h($r['title']) ?></a><?= $r['kind'] === 'draft' ? ' — <span class="post-state">Draft</span>' : ($r['kind'] === 'scheduled' ? ' — <span class="post-state">Scheduled</span>' : '') ?><?= $r['noindex'] ? ' — <span class="post-state">noindex</span>' : '' ?></strong>
    <div class="row-actions">
      <span><a href="<?= h($editUrl) ?>">Edit</a></span>
      <?php if ($r['kind'] === 'live'): ?> | <span><a href="visual.php?post=<?= h(rawurlencode($r['id'])) ?>">Visual Edit</a></span><?php endif; ?>
      <?php if ($r['kind'] === 'live' && user_can('delete')): ?> | <span class="trash"><a href="#" onclick="if(confirm('Move this to the Trash? It disappears from the site, the blog list and the sitemap until restored.')){var f=document.getElementById('posts-filter');f.action.value='trash';document.querySelectorAll('.cb-item').forEach(c=>c.checked=c.value===<?= h(json_encode($r['id'])) ?>);f.submit()}return false">Trash</a></span><?php endif; ?>
      <?php if ($view): ?> | <span class="view"><a href="<?= h($view) ?>" target="_blank" rel="noopener">View</a></span><?php endif; ?>
    </div></td>
  <?php if ($type === 'post'): ?><td><?= $r['cat'] !== '' ? '<a href="' . h($self . $amp . 'cat=' . rawurlencode($r['cat'])) . '">' . h($r['cat']) . '</a>' : '—' ?></td>
  <?php else: ?><td class="column-url"><code>/<?= h($r['slug']) ?></code></td><?php endif; ?>
  <td><span class="seo-dot seo-<?= $score >= 2 ? 'good' : ($score === 1 ? 'ok' : 'bad') ?>" title="Title <?= $len ?> chars, description <?= $dlen ?> chars"></span> <?= $score >= 2 ? 'Good' : ($score === 1 ? 'Needs work' : ($r['noindex'] ? 'Hidden' : 'Poor')) ?></td>
  <td class="date"><?= $r['kind'] === 'scheduled' ? 'Scheduled' : ($r['kind'] === 'draft' ? 'Last Modified' : 'Published') ?><br><?= h(fmt_date($r['date'], $r['kind'] === 'scheduled')) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<div class="tablenav bottom"><?= paginate($total, $per, $paged, $listUrl) ?></div>
</form>
</div>
<?php
admin_footer();

