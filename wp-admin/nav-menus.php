<?php
// Menus: the link labels and addresses in the shared header and footer files.
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('menus');
$menus = cfg('menu_files');
$file = (string)($_GET['menu'] ?? array_key_first($menus));
if (!isset($menus[$file])) $file = array_key_first($menus);
$path = root_path($file);
$src = (string)file_get_contents($path);

function menu_links(string $src): array
{
    $zones = dead_zones('<body>' . $src);
    $out = [];
    preg_match_all('/<a\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/i', $src, $m, PREG_OFFSET_CAPTURE);
    foreach ($m[0] as [$tag, $pos]) {
        if (in_zone($zones, $pos + 6)) continue;
        $el = element_at($src, $pos);
        if (!$el) continue;
        $inner = substr($src, $el[1], $el[2] - $el[1]);
        $out[] = ['start' => $el[0], 'innerStart' => $el[1], 'innerEnd' => $el[2], 'href' => get_attr($tag, 'href') ?? '', 'label' => $inner, 'plain' => !preg_match('/<[a-z]/i', $inner)];
    }
    return $out;
}

$links = menu_links($src);
if (is_post()) {
    check_csrf();
    if (!hash_equals(sha1($src), (string)($_POST['hash'] ?? ''))) { flash('The menu changed while you were editing. Nothing was saved; please try again.', 'error'); redirect('nav-menus.php?menu=' . rawurlencode($file)); }
    $new = $src;
    $n = 0;
    foreach (array_reverse($links, true) as $i => $l) {
        $label = (string)($_POST['label'][$i] ?? '');
        $href = trim((string)($_POST['href'][$i] ?? $l['href']));
        if (preg_match('/^\s*(javascript|data|vbscript):/i', $href)) continue;
        if ($l['plain'] && $label !== '' && trim($label) !== trim(html_entity_decode($l['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8'))) {
            $lead = preg_match('/^\s*/', $l['label'], $ws) ? $ws[0] : '';
            $new = substr($new, 0, $l['innerStart']) . $lead . no_php(h(trim($label))) . substr($new, $l['innerEnd']);
            $n++;
        }
        if ($href !== $l['href']) {
            $open = substr($new, $l['start'], $l['innerStart'] - $l['start']);
            $new = substr($new, 0, $l['start']) . no_php(set_attr($open, 'href', $href)) . substr($new, $l['innerStart']);
            $n++;
        }
    }
    if ($new !== $src) write_site_file($file, $new, "Menus: $n change" . ($n === 1 ? '' : 's') . " in $file");
    flash($n ? "<b>{$menus[$file]}</b> has been updated on every page." : 'No changes to save.', $n ? 'success' : 'info');
    redirect('nav-menus.php?menu=' . rawurlencode($file));
}
$pages = array_map(fn($p) => $p['slug'], array_filter(site_index(), fn($p) => $p['type'] !== 'post'));
admin_header('Menus');
?>
<div class="wrap">
<h1 class="wp-heading-inline">Menus</h1>
<hr class="wp-header-end">
<div class="manage-menus">Select a menu to edit: <select onchange="location='nav-menus.php?menu='+encodeURIComponent(this.value)"><?php foreach ($menus as $f => $label): ?><option value="<?= h($f) ?>"<?= $f === $file ? ' selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?></select> <span class="description">Changes apply to every page of the site at once.</span></div>
<form method="post" class="menu-edit">
<?= csrf_field() ?><input type="hidden" name="hash" value="<?= h(sha1($src)) ?>">
<datalist id="site-pages"><?php foreach ($pages as $s): ?><option value="<?= h($s === '' ? './' : $s) ?>"><?php endforeach; ?></datalist>
<div class="menu-settings-head"><h2><?= h($menus[$file]) ?></h2><button class="button button-primary">Save Menu</button></div>
<ul class="menu-items">
<?php foreach ($links as $i => $l): $label = $l['plain'] ? trim(html_entity_decode($l['label'], ENT_QUOTES | ENT_HTML5, 'UTF-8')) : trim(strip_tags($l['label'])); ?>
  <li class="menu-item"><div class="menu-item-bar"><span class="item-title"><?= h($label ?: '(image or icon link)') ?></span><span class="item-type"><?= str_starts_with($l['href'], 'tel:') ? 'Phone' : (str_starts_with($l['href'], 'http') ? 'Custom Link' : 'Page') ?></span></div>
    <div class="menu-item-settings">
      <label>Navigation Label <input type="text" name="label[<?= $i ?>]" value="<?= h($label) ?>"<?= $l['plain'] ? '' : ' disabled title="This link holds an image or icon; edit its address only"' ?>></label>
      <label>URL <input type="text" name="href[<?= $i ?>]" value="<?= h($l['href']) ?>" list="site-pages"></label>
    </div></li>
<?php endforeach; ?>
</ul>
<p><button class="button button-primary">Save Menu</button></p>
</form>
</div>
<?php
admin_footer();
