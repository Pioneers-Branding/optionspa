<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('settings');
$tab = in_array($_GET['tab'] ?? '', ['writing', 'permalinks'], true) ? $_GET['tab'] : 'general';
$s = settings();
if (is_post()) {
    check_csrf();
    $keys = $tab === 'writing' ? ['default_category'] : ['blogname', 'blogdescription', 'admin_email', 'timezone', 'date_format', 'time_format'];
    foreach ($keys as $k) $s[$k] = trim((string)($_POST[$k] ?? ''));
    if (!in_array($s['timezone'], timezone_identifiers_list(), true)) $s['timezone'] = cfg('timezone');
    if ($s['admin_email'] !== '' && !filter_var($s['admin_email'], FILTER_VALIDATE_EMAIL)) { flash('The administration email address is not valid.', 'error'); redirect('options-general.php'); }
    if ($s['blogname'] === '') $s['blogname'] = cfg('site_name');
    write_json(data_path('settings.json'), $s);
    log_activity('Changed ' . $tab . ' settings');
    flash('Settings saved.');
    redirect('options-general.php' . ($tab === 'general' ? '' : '?tab=' . $tab));
}
$titles = ['general' => 'General Settings', 'writing' => 'Writing Settings', 'permalinks' => 'Permalink Settings'];
admin_header($titles[$tab]);
?>
<div class="wrap">
<h1><?= $titles[$tab] ?></h1>
<?php if ($tab === 'permalinks'): ?>
<p>Every page and post lives at a short address with no ending slash, for example <code><?= h(rtrim(cfg('site_url'), '/')) ?>/tms-therapy</code>. Old WordPress addresses (<code>/category/…/</code>, trailing slashes, <code>.php</code>) redirect there automatically.</p>
<table class="form-table"><tr><th>Common settings</th><td><label><input type="radio" checked disabled> Post name <code><?= h(rtrim(cfg('site_url'), '/')) ?>/sample-post</code></label><p class="description">The permalink of a new post is set in its editor before it is published. A published address cannot change from here because links and Google results point at it; ask your developer for a redirect if one must move.</p></td></tr></table>
<?php else: ?>
<form method="post"><?= csrf_field() ?>
<table class="form-table">
<?php if ($tab === 'general'): ?>
<tr><th><label for="blogname">Site Title</label></th><td><input name="blogname" id="blogname" value="<?= h($s['blogname']) ?>" class="regular-text"><p class="description">Used in this dashboard and as the author on new posts.</p></td></tr>
<tr><th><label for="blogdescription">Tagline</label></th><td><input name="blogdescription" id="blogdescription" value="<?= h($s['blogdescription']) ?>" class="regular-text"></td></tr>
<tr><th>Site Address (URL)</th><td><input value="<?= h(cfg('site_url')) ?>" disabled class="regular-text code"></td></tr>
<tr><th><label for="admin_email">Administration Email Address</label></th><td><input type="email" name="admin_email" id="admin_email" value="<?= h($s['admin_email']) ?>" class="regular-text"></td></tr>
<tr><th><label for="timezone">Timezone</label></th><td><select name="timezone" id="timezone"><?php foreach (timezone_identifiers_list() as $tz): ?><option<?= $tz === $s['timezone'] ? ' selected' : '' ?>><?= h($tz) ?></option><?php endforeach; ?></select><p class="description">Universal time is <code><?= gmdate('Y-m-d H:i:s') ?></code>. Local time is <code><?= date('Y-m-d H:i:s') ?></code>. Scheduled posts use this timezone.</p></td></tr>
<tr><th>Date Format</th><td><fieldset><?php foreach (['F j, Y', 'Y-m-d', 'm/d/Y', 'd/m/Y'] as $f): ?><label><input type="radio" name="date_format" value="<?= h($f) ?>"<?= $s['date_format'] === $f ? ' checked' : '' ?>> <span class="date-time-text"><?= date($f) ?></span> <code><?= h($f) ?></code></label><br><?php endforeach; ?></fieldset></td></tr>
<tr><th>Time Format</th><td><fieldset><?php foreach (['g:i a', 'g:i A', 'H:i'] as $f): ?><label><input type="radio" name="time_format" value="<?= h($f) ?>"<?= $s['time_format'] === $f ? ' checked' : '' ?>> <span class="date-time-text"><?= date($f) ?></span> <code><?= h($f) ?></code></label><br><?php endforeach; ?></fieldset></td></tr>
<?php else: ?>
<tr><th><label for="default_category">Default Post Category</label></th><td><select name="default_category" id="default_category"><option value="">— None —</option><?php foreach (categories() as $c): ?><option value="<?= h($c['slug']) ?>"<?= $s['default_category'] === $c['slug'] ? ' selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></td></tr>
<tr><th>New post layout</th><td><p>New posts copy the design of <a href="<?= h(page_url(cfg('post_template') . '.php')) ?>" target="_blank" rel="noopener"><?= h(cfg('post_template')) ?></a>: same header, footer, sidebar and styling, with your title, text, image and SEO.</p></td></tr>
<?php endif; ?>
</table>
<p class="submit"><button class="button button-primary">Save Changes</button></p>
</form>
<?php endif; ?>
</div>
<?php
admin_footer();
