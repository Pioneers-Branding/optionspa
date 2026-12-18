<?php
require __DIR__ . '/lib/boot.php';
require_login();
$rel = (string)($_GET['post'] ?? '');
if (!valid_page_rel($rel)) { http_response_code(404); exit('Unknown page'); }
require_cap('pages');
$revs = revisions($rel);
if (is_post()) {
    check_csrf();
    $id = (string)($_POST['revision'] ?? '');
    if (!preg_match('/^[\w.@-]+\.php$/', $id) || !is_file(revision_dir($rel) . '/' . $id)) { flash('Revision not found.', 'error'); redirect('revision.php?post=' . rawurlencode($rel)); }
    $old = (string)file_get_contents(revision_dir($rel) . '/' . $id);
    try {
        write_site_file($rel, $old, 'Restored ' . $rel . ' to the revision of ' . fmt_date(revisions_time($id), true));
        flash('Restored to the revision from ' . h(fmt_date(revisions_time($id), true)) . '. The version before the restore was kept as a revision too.');
    } catch (Throwable $e) {
        flash(h($e->getMessage()), 'error');
    }
    redirect('post.php?post=' . rawurlencode($rel));
}
function revisions_time(string $id): int
{
    return DateTime::createFromFormat('Ymd-His', substr($id, 0, 15))?->getTimestamp() ?: time();
}
$cur = (string)file_get_contents(root_path($rel));
$sel = (string)($_GET['revision'] ?? ($revs[0]['id'] ?? ''));
$GLOBALS['__editing_type'] = parse_page($cur)['type'] === 'post' ? 'post' : 'page';
admin_header('Revisions');
$text = function (string $html): array {
    $html = preg_replace('#<(script|style)\b.*?</\1>#is', '', $html);
    $html = preg_replace('#<(/?(p|h[1-6]|li|div|br|tr|section|article))\b[^>]*>#i', "\n", $html);
    return array_values(array_filter(array_map(fn($l) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($l), ENT_QUOTES | ENT_HTML5, 'UTF-8'))), explode("\n", $html)), fn($l) => $l !== ''));
};
?>
<div class="wrap">
<h1>Compare Revisions of “<?= h(parse_page($cur)['h1'] ?: $rel) ?>”</h1>
<p><a href="post.php?post=<?= h(rawurlencode($rel)) ?>">&larr; Go to editor</a></p>
<?php if (!$revs): ?><p>No revisions yet. A revision is kept every time the page is saved from this dashboard.</p><?php else: ?>
<div class="revisions-list"><?php foreach ($revs as $r): ?><a class="<?= $r['id'] === $sel ? 'current' : '' ?>" href="revision.php?post=<?= h(rawurlencode($rel)) ?>&amp;revision=<?= h(rawurlencode($r['id'])) ?>"><?= h(fmt_date($r['time'], true)) ?><small>saved by <?= h($r['user']) ?></small></a><?php endforeach; ?></div>
<?php if ($sel && is_file(revision_dir($rel) . '/' . basename($sel))):
    $a = $text((string)file_get_contents(revision_dir($rel) . '/' . basename($sel)));
    $b = $text($cur);
    $removed = array_diff($a, $b); $added = array_diff($b, $a); ?>
<div class="revision-diff"><div><h3>That revision (<?= h(fmt_date(revisions_time(basename($sel)), true)) ?>)</h3><?php foreach ($removed ?: ['(no text differences)'] as $l): ?><p class="diff-deleted"><?= h($l) ?></p><?php endforeach; ?></div>
<div><h3>Current page</h3><?php foreach ($added ?: ['(no text differences; markup, links or SEO tags may differ)'] as $l): ?><p class="diff-added"><?= h($l) ?></p><?php endforeach; ?></div></div>
<form method="post"><?= csrf_field() ?><input type="hidden" name="revision" value="<?= h(basename($sel)) ?>"><p><button class="button button-primary" onclick="return confirm('Restore the page to this revision?')">Restore This Revision</button></p></form>
<?php endif; endif; ?>
</div>
<?php
admin_footer();
