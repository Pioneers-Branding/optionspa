<?php
require __DIR__ . '/lib/boot.php';
$user = require_login();

// What is being edited: a live file, a queued (scheduled) post, a draft, or a new post.
$mode = 'new';
$rel = '';
$draft = null;
$sched = null;
if (isset($_GET['post'])) {
    $rel = (string)$_GET['post'];
    if (!valid_page_rel($rel)) { http_response_code(404); exit('Unknown page'); }
    $mode = 'live';
} elseif (isset($_GET['scheduled'])) {
    $sched = scheduled_posts()[(string)$_GET['scheduled']] ?? null;
    if (!$sched || !is_file($sched['src'])) { flash('That scheduled post has already been published or removed.', 'warning'); redirect('edit.php'); }
    $mode = 'scheduled';
} elseif (isset($_GET['draft'])) {
    $draft = drafts()[(string)$_GET['draft']] ?? null;
    if (!$draft) { flash('Draft not found.', 'error'); redirect('edit.php?post_status=draft'); }
    $mode = 'draft';
}

$path = $mode === 'live' ? root_path($rel) : ($mode === 'scheduled' ? $sched['src'] : '');
$src = $path ? (string)file_get_contents($path) : '';
$info = $src !== '' ? parse_page($src) : null;
$type = $info['type'] ?? 'post';
if ($mode === 'live' && $type === 'category') $type = 'page';
$GLOBALS['__editing_type'] = $type;
require_cap($type === 'page' ? 'pages' : 'posts');
$seoMeta = read_json(cfg('data') . '/seo-meta.json');
$metaKey = $mode === 'live' ? $rel : ($mode === 'scheduled' ? $sched['slug'] . '.php' : '');
$focus = $metaKey ? ($seoMeta[$metaKey]['focus'] ?? '') : ($draft['focus'] ?? '');
$cats = categories();
$unfiltered = user_can('unfiltered_html');

if (is_post()) {
    check_csrf();
    $in = fn($k) => trim((string)($_POST[$k] ?? ''));
    $act = (string)($_POST['do'] ?? 'save');
    try {
        if ($mode === 'live' || $mode === 'scheduled') {
            if (!hash_equals(sha1($src), (string)($_POST['hash'] ?? ''))) throw new RuntimeException('This page was changed by someone else while you were editing. Your changes were not saved. Reload to see the latest version.');
            if ($act === 'trash' && $mode === 'live') {
                require_cap('delete');
                trash_page($rel);
                flash('1 item moved to the Trash. <a href="tools.php?page=trash">Undo</a>');
                redirect($type === 'page' ? 'edit.php?post_type=page' : 'edit.php');
            }
            if ($act === 'unschedule' && $mode === 'scheduled') {
                $q = unschedule($sched['slug']);
                $body = ($r = body_range($src)) ? substr($src, $r[1], $r[2] - $r[1]) : '';
                $id = save_draft(['title' => $info['h1'], 'slug' => $sched['slug'], 'seo_title' => $info['title'], 'desc' => $info['desc'], 'body' => trim($body), 'image' => local_rel($info['image']) ?? $info['image'], 'category' => array_search($info['section'], array_column($cats, 'name', 'slug')) ?: '']);
                @unlink($sched['src']);
                @unlink(cfg('scheduler') . '/' . ($q['card'] ?? 'x/none'));
                log_activity('Unscheduled "' . $sched['title'] . '" (now a draft)');
                flash('Post switched to draft.');
                redirect('post.php?draft=' . $id);
            }
            $new = $src;
            if ($info['has_body'] && isset($_POST['body'])) {
                $r = body_range($new);
                $posted = str_replace("\r\n", "\n", (string)$_POST['body']);
                if (trim($posted) !== trim(substr($new, $r[1], $r[2] - $r[1]))) $new = substr($new, 0, $r[1]) . "\n" . clean_html($posted, $unfiltered) . "\n" . substr($new, $r[2]);
            }
            $new = apply_seo($new, ['title' => $in('seo_title'), 'desc' => $in('seo_desc'), 'h1' => $in('post_title'), 'noindex' => !empty($_POST['noindex']), 'image' => $in('featured')]);
            if ($new !== $src && $type === 'post') $new = set_modified($new, gmdate('Y-m-d\TH:i:s\Z'));
            $seoMeta[$metaKey]['focus'] = $in('focus');
            write_json(data_path('seo-meta.json'), $seoMeta);
            if ($mode === 'live') {
                if ($new !== $src) {
                    write_site_file($rel, $new, 'Updated "' . ($in('post_title') ?: $info['title']) . '"');
                    sitemap_touch(page_url($rel));
                }
                flash(($type === 'page' ? 'Page' : 'Post') . ' updated. <a href="' . h(page_url($rel)) . '" target="_blank" rel="noopener">View ' . $type . '</a>');
                redirect('post.php?post=' . rawurlencode($rel));
            }
            // Scheduled: rewrite the queued file, then reschedule or publish now.
            atomic_write($sched['src'], $new);
            $m = scheduler_manifest();
            $at = $act === 'publish_now' ? gmdate('Y-m-d\TH:i:s\Z') : gmdate('Y-m-d\TH:i:s\Z', strtotime($in('publish_at') ?: $sched['publishAt']));
            foreach ($m['posts'] as &$q) if ($q['slug'] === $sched['slug']) {
                $q['publishAt'] = $at;
                $q['title'] = $in('post_title') ?: $q['title'];
                $q['metaTitle'] = $in('seo_title');
                $q['metaDescription'] = $in('seo_desc');
            }
            unset($q);
            save_scheduler_manifest($m);
            if ($act === 'publish_now') {
                $destRel = $sched['dest'];
                write_site_file($destRel, $new, 'Published scheduled post "' . $sched['title'] . '" now');
                $cardFile = cfg('scheduler') . '/' . ($sched['card'] ?? '');
                $blogRel = cfg('blog_index');
                $blog = (string)file_get_contents(root_path($blogRel));
                if (is_file($cardFile) && str_contains($blog, cfg('blog_marker')) && !str_contains($blog, 'data-post-slug="' . $sched['slug'] . '"')) {
                    write_site_file($blogRel, str_replace(cfg('blog_marker'), cfg('blog_marker') . "\n" . no_php((string)file_get_contents($cardFile)), $blog), 'Blog index: listed "' . $sched['title'] . '"');
                }
                sitemap_add(page_url($destRel), local_rel($info['image']) ?? '');
                flash('Post published. <a href="' . h(page_url($destRel)) . '" target="_blank" rel="noopener">View post</a>');
                redirect('post.php?post=' . rawurlencode($destRel));
            }
            log_activity('Updated scheduled post "' . $sched['title'] . '" (' . $at . ')');
            flash('Scheduled post updated. It will go live ' . h(fmt_date($at, true)) . '.');
            redirect('post.php?scheduled=' . rawurlencode($sched['slug']));
        }

        // New post or draft.
        $d = [
            'id' => $draft['id'] ?? '', 'title' => $in('post_title'), 'slug' => sanitize_slug($in('post_name') ?: $in('post_title')),
            'seo_title' => $in('seo_title'), 'desc' => $in('seo_desc'), 'focus' => $in('focus'), 'body' => clean_html(str_replace("\r\n", "\n", (string)($_POST['body'] ?? '')), $unfiltered),
            'image' => $in('featured'), 'image_alt' => $in('featured_alt'), 'category' => isset($cats[$in('category')]) ? $in('category') : '',
            'author' => $draft['author'] ?? $user['login'],
        ];
        if ($act === 'save') {
            $id = save_draft($d);
            log_activity('Saved draft "' . $d['title'] . '"');
            flash('Draft saved.');
            redirect('post.php?draft=' . $id);
        }
        // Publish or schedule.
        $errors = [];
        if ($d['title'] === '') $errors[] = 'Add a title.';
        if ($d['slug'] === '') $errors[] = 'Add a permalink.';
        if (mb_strlen(strip_tags($d['body'])) < 50) $errors[] = 'Write the post content first.';
        if ($d['image'] === '') $errors[] = 'Set a featured image (it is the large picture at the top of the post).';
        if ($d['desc'] === '') $errors[] = 'Add a meta description (it is also the excerpt on the blog page).';
        if (is_file(cfg('root') . '/' . $d['slug'] . '.php') || isset(scheduled_posts()[$d['slug']])) $errors[] = 'The permalink /' . h($d['slug']) . ' is already used. Pick another.';
        if ($errors) {
            $id = save_draft($d);
            flash('Not published yet: ' . implode(' ', $errors) . ' Your draft was saved.', 'error');
            redirect('post.php?draft=' . $id);
        }
        $whenTs = $in('publish_at') !== '' && ($_POST['when'] ?? 'now') === 'later' ? strtotime($in('publish_at')) : time();
        $p = $d + ['date' => gmdate('Y-m-d\TH:i:s\Z', $whenTs), 'image_alt' => $d['image_alt']];
        if ($whenTs > time() + 120) {
            schedule_post($p, $p['date']);
            if ($draft) delete_draft($draft['id']);
            $seoMeta[$d['slug'] . '.php']['focus'] = $d['focus'];
            write_json(data_path('seo-meta.json'), $seoMeta);
            flash('Post scheduled for ' . h(fmt_date($whenTs, true)) . '.');
            redirect('post.php?scheduled=' . rawurlencode($d['slug']));
        }
        publish_post_now($p);
        if ($draft) delete_draft($draft['id']);
        $seoMeta[$d['slug'] . '.php']['focus'] = $d['focus'];
        write_json(data_path('seo-meta.json'), $seoMeta);
        flash('Post published. <a href="' . h(page_url($d['slug'] . '.php')) . '" target="_blank" rel="noopener">View post</a>');
        redirect('post.php?post=' . rawurlencode($d['slug'] . '.php'));
    } catch (Throwable $e) {
        flash(h($e->getMessage()), 'error');
        redirect($_SERVER['REQUEST_URI']);
    }
}

// ---- values for the form
if ($mode === 'live' || $mode === 'scheduled') {
    $r = body_range($src);
    $v = ['title' => $info['h1'], 'slug' => $mode === 'live' ? slug_of($rel) : $sched['slug'], 'seo_title' => $info['title'], 'desc' => $info['desc'],
        'body' => $r ? trim(substr($src, $r[1], $r[2] - $r[1])) : '', 'image' => $info['image'], 'category' => array_search($info['section'], array_column($cats, 'name', 'slug')) ?: '', 'noindex' => $info['noindex']];
} else {
    $v = ['title' => $draft['title'] ?? '', 'slug' => $draft['slug'] ?? '', 'seo_title' => $draft['seo_title'] ?? '', 'desc' => $draft['desc'] ?? '', 'body' => $draft['body'] ?? '',
        'image' => $draft['image'] ?? '', 'image_alt' => $draft['image_alt'] ?? '', 'category' => $draft['category'] ?? setting('default_category'), 'noindex' => false];
}
$hasBody = $mode === 'new' || $mode === 'draft' || ($info['has_body'] ?? false);
$url = $mode === 'live' ? page_url($rel) : rtrim(cfg('site_url'), '/') . '/' . ($v['slug'] ?: '…');
$revs = $mode === 'live' ? revisions($rel) : [];
$heading = match ($mode) { 'new' => 'Add New Post', 'draft' => 'Edit Post', 'scheduled' => 'Edit Post', default => $type === 'page' ? 'Edit Page' : 'Edit Post' };
$imgSrc = $v['image'] ? '/' . (local_rel($v['image']) ?? '') : '';

admin_header($heading, 'post-php');
?>
<div class="wrap">
<h1 class="wp-heading-inline"><?= h($heading) ?></h1>
<?php if ($mode !== 'new' && $type === 'post'): ?><a href="post-new.php" class="page-title-action">Add New Post</a><?php endif; ?>
<?php if ($mode === 'live'): ?><a href="visual.php?post=<?= h(rawurlencode($rel)) ?>" class="page-title-action">Open Visual Editor</a><?php endif; ?>
<hr class="wp-header-end">
<form method="post" id="post" class="post-form" data-mode="<?= h($mode) ?>">
<?= csrf_field() ?>
<input type="hidden" name="hash" value="<?= h(sha1($src)) ?>">
<input type="hidden" name="do" value="save" id="do-field">
<div id="poststuff"><div id="post-body" class="columns-2">
<div id="post-body-content">
  <div id="titlediv"><input type="text" name="post_title" id="title" value="<?= h($v['title']) ?>" placeholder="Add title" autocomplete="off" spellcheck="true"<?= $info && $info['h1'] === '' && $mode === 'live' ? ' disabled title="This page has no H1 heading to change"' : '' ?>>
    <div id="edit-slug-box"><strong>Permalink:</strong>
      <?php if ($mode === 'new' || $mode === 'draft'): ?><span class="permalink-base"><?= h(rtrim(cfg('site_url'), '/')) ?>/</span><input type="text" name="post_name" id="post_name" value="<?= h($v['slug']) ?>" placeholder="auto-from-title" pattern="[a-z0-9\-]*">
      <?php else: ?><a href="<?= h($url) ?>" target="_blank" rel="noopener"><?= h($url) ?></a><?php endif; ?>
    </div>
  </div>

  <?php if ($hasBody): ?>
  <div class="wpa-editor" data-editor>
    <div class="wp-editor-tools">
      <button type="button" class="button insert-media" data-insert-media><?= icon('media') ?> Add Media</button>
      <div class="wp-editor-tabs"><button type="button" class="wp-switch-editor switch-tmce active" data-tab="visual">Visual</button><button type="button" class="wp-switch-editor switch-html" data-tab="text">Code</button></div>
    </div>
    <div class="mce-toolbar">
      <select data-cmd="formatBlock" title="Paragraph format"><option value="p">Paragraph</option><option value="h2">Heading 2</option><option value="h3">Heading 3</option><option value="h4">Heading 4</option><option value="pre">Preformatted</option></select>
      <button type="button" data-cmd="bold" title="Bold"><b>B</b></button><button type="button" data-cmd="italic" title="Italic"><i>I</i></button>
      <button type="button" data-cmd="insertUnorderedList" title="Bulleted list">•≡</button><button type="button" data-cmd="insertOrderedList" title="Numbered list">1≡</button>
      <button type="button" data-cmd="formatBlock" data-val="blockquote" title="Blockquote">❝</button>
      <button type="button" data-cmd="justifyLeft" title="Align left">⟸</button><button type="button" data-cmd="justifyCenter" title="Align center">≡</button><button type="button" data-cmd="justifyRight" title="Align right">⟹</button>
      <button type="button" data-cmd="link" title="Insert/edit link">🔗</button><button type="button" data-cmd="unlink" title="Remove link">⛓︎̸</button>
      <button type="button" data-cmd="insertHorizontalRule" title="Horizontal line">―</button>
      <button type="button" data-cmd="removeFormat" title="Clear formatting">T̸</button>
      <button type="button" data-cmd="undo" title="Undo">↶</button><button type="button" data-cmd="redo" title="Redo">↷</button>
    </div>
    <div class="wpa-visual entry-content" contenteditable="true"></div>
    <textarea class="wpa-text" name="body" spellcheck="false"><?= h($v['body']) ?></textarea>
    <div class="editor-footer"><span data-wordcount>Word count: 0</span><?php if ($mode === 'live'): ?><span>Last edited <?= h(fmt_date(filemtime($path), true)) ?></span><?php endif; ?></div>
  </div>
  <?php else: ?>
  <div class="postbox designed-layout"><div class="inside">
    <h3>This page uses a designed layout</h3>
    <p>Its text, buttons and images sit inside a page-builder design, so they are edited right on the page: click any heading, paragraph, button or picture and change it in place.</p>
    <p><a class="button button-primary button-large" href="visual.php?post=<?= h(rawurlencode($rel)) ?>">Open Visual Editor</a></p>
  </div></div>
  <?php endif; ?>

  <div class="postbox" id="seo-box"><h2 class="hndle"><?= icon('seo') ?> SEO</h2><div class="inside">
    <div class="snippet-preview"><div class="sp-url"><?= h(preg_replace('#^https?://#', '', $url)) ?></div><div class="sp-title" data-sp-title></div><div class="sp-desc" data-sp-desc></div></div>
    <p><label for="seo_title">SEO title</label><input type="text" id="seo_title" name="seo_title" value="<?= h($v['seo_title']) ?>" data-count="60"><span class="counter"></span></p>
    <p><label for="seo_desc">Meta description</label><textarea id="seo_desc" name="seo_desc" rows="3" data-count="160"><?= h($v['desc']) ?></textarea><span class="counter"></span></p>
    <p><label for="focus">Focus keyword</label><input type="text" id="focus" name="focus" value="<?= h($focus) ?>" placeholder="e.g. TMS therapy Reading PA"></p>
    <ul class="seo-checks" data-seo-checks></ul>
    <?php if ($mode === 'live'): ?><p><label><input type="checkbox" name="noindex" value="1"<?= $v['noindex'] ? ' checked' : '' ?>> Hide this page from search engines (noindex)</label></p><?php endif; ?>
  </div></div>
</div>

<div id="postbox-container-1" class="postbox-container">
  <div class="postbox" id="submitdiv"><h2 class="hndle"><?= $mode === 'live' ? 'Update' : 'Publish' ?></h2><div class="inside">
    <div class="misc-pub-section">Status: <b><?= ['new' => 'Draft', 'draft' => 'Draft', 'scheduled' => 'Scheduled', 'live' => 'Published'][$mode] ?></b></div>
    <div class="misc-pub-section">Visibility: <b><?= $v['noindex'] ? 'Public, hidden from search' : 'Public' ?></b></div>
    <?php if ($mode === 'live'): ?>
      <div class="misc-pub-section">Published on: <b><?= h(fmt_date($info['published'] ?: filemtime($path))) ?></b></div>
      <div class="misc-pub-section">Revisions: <b><?= count($revs) ?></b> <?php if ($revs): ?><a href="revision.php?post=<?= h(rawurlencode($rel)) ?>">Browse</a><?php endif; ?></div>
    <?php elseif ($mode === 'scheduled'): ?>
      <div class="misc-pub-section">Goes live: <input type="datetime-local" name="publish_at" value="<?= h(date('Y-m-d\TH:i', strtotime($sched['publishAt']))) ?>"></div>
    <?php else: ?>
      <div class="misc-pub-section">Publish: <label><input type="radio" name="when" value="now" checked onchange="this.form.querySelector('.when-later').hidden=true"> immediately</label>
        <label><input type="radio" name="when" value="later" onchange="this.form.querySelector('.when-later').hidden=false"> on a date</label>
        <div class="when-later" hidden><input type="datetime-local" name="publish_at" min="<?= date('Y-m-d\TH:i') ?>"> <small><?= h(setting('timezone')) ?></small></div></div>
    <?php endif; ?>
    <div id="major-publishing-actions">
      <?php if ($mode === 'live'): ?>
        <?php if (user_can('delete')): ?><a class="submitdelete" href="#" onclick="if(confirm('Move this to the Trash? It disappears from the site, the blog list and the sitemap until restored.')){document.getElementById('do-field').value='trash';document.getElementById('post').submit()}return false">Move to Trash</a><?php endif; ?>
        <a class="button preview" href="<?= h($url) ?>" target="_blank" rel="noopener">View</a>
        <button class="button button-primary button-large" data-do="save">Update</button>
      <?php elseif ($mode === 'scheduled'): ?>
        <a class="submitdelete" href="#" onclick="document.getElementById('do-field').value='unschedule';document.getElementById('post').submit();return false">Switch to draft</a>
        <button class="button" data-do="publish_now" onclick="return confirm('Publish this post on the site right now?')">Publish now</button>
        <button class="button button-primary button-large" data-do="save">Update</button>
      <?php else: ?>
        <?php if ($mode === 'draft' && user_can('delete')): ?><a class="submitdelete" href="#" onclick="if(confirm('Delete this draft?')){var f=document.createElement('form');f.method='post';f.action='edit.php';f.innerHTML=<?= h(json_encode(csrf_field() . '<input name="action" value="delete_draft"><input name="post[]" value="' . h($draft['id']) . '">')) ?>;document.body.appendChild(f);f.submit()}return false">Delete</a><?php endif; ?>
        <button class="button" data-do="save">Save Draft</button>
        <button class="button button-primary button-large" data-do="publish">Publish</button>
      <?php endif; ?>
    </div>
  </div></div>

  <?php if ($type === 'post'): ?>
  <div class="postbox"><h2 class="hndle">Categories</h2><div class="inside categorydiv">
    <?php if ($mode === 'live' || $mode === 'scheduled'): ?>
      <p><?= $v['category'] !== '' ? h($cats[$v['category']]['name']) : ($info['section'] !== '' ? h($info['section']) : 'Uncategorized') ?></p><p class="description">Set when the post was published.</p>
    <?php else: ?>
      <ul class="categorychecklist"><?php foreach ($cats as $c): ?><li><label><input type="radio" name="category" value="<?= h($c['slug']) ?>"<?= $v['category'] === $c['slug'] ? ' checked' : '' ?>> <?= h($c['name']) ?></label></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div></div>
  <?php endif; ?>

  <div class="postbox" id="postimagediv"><h2 class="hndle">Featured image</h2><div class="inside">
    <input type="hidden" name="featured" value="<?= h(local_rel($v['image']) ?? $v['image']) ?>" data-featured>
    <input type="hidden" name="featured_alt" value="<?= h($v['image_alt'] ?? '') ?>" data-featured-alt>
    <a href="#" class="featured-preview" data-pick-featured><?= $imgSrc !== '/' && $imgSrc !== '' ? '<img src="' . h($imgSrc) . '" alt="">' : 'Set featured image' ?></a>
    <p class="description">Shown when the page is shared on social media<?= $type === 'post' ? ' and on the blog list' : '' ?>.</p>
    <?php if ($v['image']): ?><p><a href="#" class="remove-featured" onclick="this.closest('.inside').querySelector('[data-featured]').value='';this.closest('.inside').querySelector('.featured-preview').textContent='Set featured image';return false">Remove featured image</a></p><?php endif; ?>
  </div></div>
</div>
</div></div>
</form>
</div>
<?php
admin_footer();
