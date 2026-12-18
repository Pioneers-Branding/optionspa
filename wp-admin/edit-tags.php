<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('posts');
$cats = categories();
$counts = [];
foreach (site_index() as $p) if ($p['type'] === 'post' && $p['section'] !== '') $counts[strtolower($p['section'])] = ($counts[strtolower($p['section'])] ?? 0) + 1;
admin_header('Categories');
?>
<div class="wrap">
<h1 class="wp-heading-inline">Categories</h1>
<hr class="wp-header-end">
<div id="col-container">
<div id="col-left"><div class="form-wrap">
  <h2>About categories</h2>
  <p>Each category is an archive page on the site that lists its posts. New posts pick one of these categories in the editor; it sets the label on the blog card and the article section Google reads.</p>
  <p>The text at the top of a category page (title, intro, description) is edited like any other page: use <b>Edit</b> next to the category.</p>
</div></div>
<div id="col-right">
<table class="wp-list-table widefat fixed striped">
<thead><tr><th>Name</th><th>Description</th><th>Slug</th><th class="num">Count</th></tr></thead>
<tbody>
<?php foreach ($cats as $c): ?>
<tr><td class="has-row-actions"><strong><a class="row-title" href="post.php?post=<?= h(rawurlencode($c['file'])) ?>"><?= h($c['name']) ?></a></strong>
  <div class="row-actions"><span><a href="post.php?post=<?= h(rawurlencode($c['file'])) ?>">Edit</a></span> | <span><a href="visual.php?post=<?= h(rawurlencode($c['file'])) ?>">Visual Edit</a></span> | <span class="view"><a href="<?= h(page_url($c['file'])) ?>" target="_blank" rel="noopener">View</a></span></div></td>
  <td><?= h(mb_strimwidth($c['desc'], 0, 110, '…')) ?></td><td><?= h($c['slug']) ?></td>
  <td class="num"><a href="edit.php?cat=<?= h(rawurlencode($c['name'])) ?>"><?= (int)($counts[strtolower($c['name'])] ?? 0) ?></a></td></tr>
<?php endforeach; ?>
</tbody></table>
</div></div>
</div>
<?php
admin_footer();
