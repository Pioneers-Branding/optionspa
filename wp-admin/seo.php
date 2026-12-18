<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('pages');
$filter = (string)($_GET['f'] ?? '');
$rows = site_index();
$issues = function (array $p): array {
    $o = [];
    $tl = mb_strlen($p['title']); $dl = mb_strlen($p['desc']);
    if ($p['title'] === '') $o[] = 'No title';
    elseif ($tl > 65) $o[] = "Title too long ($tl)";
    elseif ($tl < 25) $o[] = "Title short ($tl)";
    if ($p['desc'] === '') $o[] = 'No description';
    elseif ($dl > 165) $o[] = "Description long ($dl)";
    elseif ($dl < 70) $o[] = "Description short ($dl)";
    if ($p['h1'] === '') $o[] = 'No H1';
    if ($p['type'] === 'post' && $p['words'] && $p['words'] < 600) $o[] = "Thin ({$p['words']} words)";
    return $o;
};
$titles = array_count_values(array_map(fn($p) => mb_strtolower($p['title']), $rows));
$list = [];
foreach ($rows as $rel => $p) {
    $i = $issues($p);
    if (($titles[mb_strtolower($p['title'])] ?? 0) > 1) $i[] = 'Duplicate title';
    if ($p['noindex']) $i = ['Hidden (noindex)'];
    if ($filter === 'issues' && (!$i || $p['noindex'])) continue;
    $list[$rel] = $p + ['issues' => $i];
}
uasort($list, fn($a, $b) => count($b['issues']) <=> count($a['issues']) ?: strcmp($a['slug'], $b['slug']));
$withIssues = count(array_filter($rows, fn($p) => $issues($p) && !$p['noindex']));
admin_header('SEO Overview');
?>
<div class="wrap">
<h1 class="wp-heading-inline">SEO Overview</h1>
<hr class="wp-header-end">
<p>The title and description each page shows in Google. Click a page to fix it in its SEO box.</p>
<ul class="subsubsub"><li><a href="seo.php"<?= $filter === '' ? ' class="current"' : '' ?>>All <span class="count">(<?= count($rows) ?>)</span></a> |</li><li><a href="seo.php?f=issues"<?= $filter === 'issues' ? ' class="current"' : '' ?>>Needs attention <span class="count">(<?= $withIssues ?>)</span></a></li></ul>
<table class="wp-list-table widefat fixed striped seo-table"><thead><tr><th style="width:28%">Page</th><th>Search result preview</th><th style="width:22%">Issues</th></tr></thead><tbody>
<?php foreach ($list as $rel => $p): ?>
<tr><td class="has-row-actions"><strong><a class="row-title" href="post.php?post=<?= h(rawurlencode($rel)) ?>#seo-box"><?= h($p['h1'] ?: $p['title'] ?: $rel) ?></a></strong><br><code>/<?= h($p['slug']) ?></code> <span class="post-state"><?= h(ucfirst($p['type'])) ?></span></td>
<td><div class="snippet-preview mini"><div class="sp-title"><?= h(mb_strimwidth($p['title'], 0, 70, '…')) ?></div><div class="sp-desc"><?= h(mb_strimwidth($p['desc'] ?: '(no meta description: Google will pick text from the page)', 0, 170, '…')) ?></div></div></td>
<td><?php if (!$p['issues']): ?><span class="seo-dot seo-good"></span> Good<?php else: foreach ($p['issues'] as $x): ?><span class="issue-tag"><?= h($x) ?></span><?php endforeach; endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php
admin_footer();
