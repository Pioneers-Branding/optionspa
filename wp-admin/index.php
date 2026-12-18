<?php
require __DIR__ . '/lib/boot.php';
$u = require_login();

if (is_post() && isset($_POST['quickdraft'])) {
    check_csrf();
    require_cap('posts');
    $title = trim((string)($_POST['post_title'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));
    if ($title !== '' || $content !== '') {
        $body = implode("\n", array_map(fn($para) => '<p>' . nl2br(h(trim($para))) . '</p>', preg_split('/\n\s*\n/', $content) ?: []));
        save_draft(['title' => $title ?: '(no title)', 'body' => $content === '' ? '' : $body, 'slug' => sanitize_slug($title)]);
        log_activity('Saved quick draft "' . $title . '"');
        flash('Draft saved. <a href="edit.php?post_status=draft">View drafts</a>');
    }
    redirect('index.php');
}

$index = site_index();
$posts = array_filter($index, fn($p) => $p['type'] === 'post');
$pages = array_filter($index, fn($p) => $p['type'] === 'page');
$scheduled = scheduled_posts();
$drafts = drafts();
$recent = $posts;
uasort($recent, fn($a, $b) => strcmp($b['published'] ?: date('c', $b['mtime']), $a['published'] ?: date('c', $a['mtime'])));
$recent = array_slice($recent, 0, 6, true);
$missingDesc = count(array_filter($index, fn($p) => $p['desc'] === '' && !$p['noindex']));
$hour = (int)date('G');

admin_header('Dashboard');
?>
<div class="wrap">
<h1>Dashboard</h1>
<div class="welcome-panel">
  <h2><?= $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening') ?>, <?= h($u['display'] ?: $u['login']) ?>!</h2>
  <p class="about-description">Manage the <?= h(setting('blogname')) ?> website: write posts, update pages, upload media and keep search listings in shape.</p>
  <div class="welcome-panel-column-container">
    <div class="welcome-panel-column"><?= icon('posts') ?><div><h3>Author rich content</h3><p>Write a new blog post and publish it now or schedule it.</p><a class="button button-primary" href="post-new.php">Write your first post</a></div></div>
    <div class="welcome-panel-column"><?= icon('pages') ?><div><h3>Edit your pages</h3><p>Click any text or image on a page and change it in place.</p><a href="edit.php?post_type=page">Manage pages</a></div></div>
    <div class="welcome-panel-column"><?= icon('seo') ?><div><h3>Search appearance</h3><p>Titles and descriptions that Google shows for every page.</p><a href="seo.php">Open SEO overview</a></div></div>
  </div>
</div>

<div id="dashboard-widgets" class="metabox-holder">
<div class="postbox-container">
  <div class="postbox"><h2 class="hndle">At a Glance</h2><div class="inside">
    <ul class="glance">
      <li><a href="edit.php"><?= icon('posts') ?> <?= count($posts) ?> Posts</a></li>
      <li><a href="edit.php?post_type=page"><?= icon('pages') ?> <?= count($pages) ?> Pages</a></li>
      <li><a href="edit.php?post_status=future"><?= icon('posts') ?> <?= count($scheduled) ?> Scheduled</a></li>
      <li><a href="edit.php?post_status=draft"><?= icon('posts') ?> <?= count($drafts) ?> Drafts</a></li>
      <li><a href="upload.php"><?= icon('media') ?> <?= count(media_items()) ?> Media files</a></li>
      <li><a href="edit-tags.php"><?= icon('posts') ?> <?= count(categories()) ?> Categories</a></li>
    </ul>
    <p class="glance-foot">Site address: <a href="<?= h(cfg('site_url')) ?>" target="_blank" rel="noopener"><?= h(preg_replace('#^https?://#', '', cfg('site_url'))) ?></a></p>
  </div></div>

  <div class="postbox"><h2 class="hndle">Activity</h2><div class="inside activity">
    <?php if ($scheduled): ?><h3>Publishing Soon</h3><ul>
      <?php foreach (array_slice($scheduled, 0, 5) as $s): ?><li><span><?= h(fmt_date($s['publishAt'], true)) ?></span> <a href="post.php?scheduled=<?= h(rawurlencode($s['slug'])) ?>"><?= h($s['title']) ?></a></li><?php endforeach; ?>
    </ul><?php endif; ?>
    <h3>Recently Published</h3><ul>
      <?php foreach ($recent as $rel => $p): ?><li><span><?= h(fmt_date($p['published'] ?: $p['mtime'])) ?></span> <a href="post.php?post=<?= h(rawurlencode($rel)) ?>"><?= h($p['h1'] ?: $p['title']) ?></a></li><?php endforeach; ?>
    </ul>
  </div></div>

  <div class="postbox"><h2 class="hndle">Site Health Status</h2><div class="inside">
    <?php $issues = health_issues(); ?>
    <div class="health <?= $issues ? 'health-warn' : 'health-good' ?>"><span class="health-ring"></span><div><b><?= $issues ? 'Should be improved' : 'Good' ?></b><p><?= $issues ? count($issues) . ' item' . (count($issues) > 1 ? 's need' : ' needs') . ' your attention.' : 'Your site is in good shape.' ?> <a href="tools.php?page=health">Visit the Site Health screen</a></p></div></div>
  </div></div>
</div>

<div class="postbox-container">
  <?php if (user_can('posts')): ?>
  <div class="postbox"><h2 class="hndle">Quick Draft</h2><div class="inside">
    <form method="post" class="quick-draft"><?= csrf_field() ?><input type="hidden" name="quickdraft" value="1">
      <label for="qd-title">Title</label><input id="qd-title" name="post_title" type="text" autocomplete="off">
      <label for="qd-content">Content</label><textarea id="qd-content" name="content" rows="4" placeholder="What’s on your mind?"></textarea>
      <p><button class="button button-primary">Save Draft</button></p>
    </form>
    <?php if ($drafts): ?><h3 class="drafts-h">Your Recent Drafts <a href="edit.php?post_status=draft">View all drafts</a></h3><ul class="drafts">
      <?php foreach (array_slice($drafts, 0, 3) as $d): ?><li><a href="post.php?draft=<?= h($d['id']) ?>"><?= h($d['title']) ?></a> <time><?= h(fmt_date($d['modified'])) ?></time></li><?php endforeach; ?>
    </ul><?php endif; ?>
  </div></div>
  <?php endif; ?>

  <div class="postbox"><h2 class="hndle">Search Appearance</h2><div class="inside">
    <p><b><?= count($index) ?></b> pages and posts are live. <b><?= $missingDesc ?></b> have no meta description.</p>
    <p><a class="button" href="seo.php">Review titles and descriptions</a></p>
  </div></div>

  <div class="postbox"><h2 class="hndle">Recent Admin Activity</h2><div class="inside">
    <ul class="log"><?php foreach (activity(8) as $a): ?><li><time><?= h(fmt_date($a['t'], true)) ?></time> <b><?= h($a['user']) ?></b> <?= h($a['what']) ?></li><?php endforeach; ?></ul>
    <p><a href="tools.php">View the full activity log</a></p>
  </div></div>
</div>
</div>
</div>
<?php
admin_footer();
