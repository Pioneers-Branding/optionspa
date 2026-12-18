<?php
// Visual editor: the live page in a frame, every text block and image clickable and editable in place.
require __DIR__ . '/lib/boot.php';
require_login();
$rel = (string)($_GET['post'] ?? '');
if (!valid_page_rel($rel)) { http_response_code(404); exit('Unknown page'); }
$path = root_path($rel);
$src = (string)file_get_contents($path);
$info = parse_page($src);
$GLOBALS['__editing_type'] = $info['type'] === 'post' ? 'post' : 'page';
require_cap($info['type'] === 'post' ? 'posts' : 'pages');

if (is_post()) {
    check_csrf();
    $in = json_decode((string)file_get_contents('php://input'), true) ?: [];
    if (!hash_equals(sha1($src), (string)($in['hash'] ?? ''))) json_out(['error' => 'This page was changed by someone else while you were editing. Reload the editor to get the latest version; your unsaved changes will be lost.'], 409);
    $blocks = editable_blocks($src);
    $edits = [];
    foreach ((array)($in['edits'] ?? []) as $id => $e) {
        if (!ctype_digit((string)$id) || !isset($blocks[(int)$id]) || !is_array($e)) json_out(['error' => 'The page structure changed; reload the editor.'], 409);
        $edits[(int)$id] = $e;
    }
    uksort($edits, fn($a, $b) => $blocks[$b]['start'] <=> $blocks[$a]['start']);
    $unfiltered = user_can('unfiltered_html');
    $new = $src;
    foreach ($edits as $id => $e) {
        $b = $blocks[$id];
        $open = substr($new, $b['start'], $b['innerStart'] - $b['start']);
        if ($b['tag'] === 'img') {
            if (isset($e['src'])) {
                $s = (string)$e['src'];
                if (!valid_media_rel(ltrim($s, '/')) && !preg_match('#^https://[^\s"<>]+$#', $s)) json_out(['error' => 'Pick the image from the Media Library.'], 422);
                $s = ltrim($s, '/');
                if (str_starts_with(get_attr($open, 'src') ?? '', '/')) $s = '/' . $s;
                $open = set_attr($open, 'src', $s);
                foreach (['data-src', 'data-lazy-src'] as $lazy) if (get_attr($open, $lazy) !== null) $open = set_attr($open, $lazy, $s);
                foreach (['srcset', 'sizes', 'data-srcset', 'data-lazy-srcset'] as $gone) $open = set_attr($open, $gone, null);
                if ($dim = image_dims($s)) {
                    if (get_attr($open, 'width') !== null && get_attr($open, 'height') !== null) {
                        $w = (int)get_attr($open, 'width');
                        $open = set_attr($open, 'height', (string)max(1, (int)round($w * $dim[1] / $dim[0])));
                    }
                }
            }
            if (isset($e['alt'])) $open = set_attr($open, 'alt', trim((string)$e['alt']));
            $new = substr($new, 0, $b['start']) . no_php($open) . substr($new, $b['innerStart']);
            continue;
        }
        if (isset($e['html'])) {
            $html = preg_replace('/\s(?:data-wpa="\d+"|contenteditable="[^"]*"|spellcheck="[^"]*")/', '', (string)$e['html']);
            $new = substr($new, 0, $b['innerStart']) . clean_html($html, $unfiltered) . substr($new, $b['innerEnd']);
        }
        if (isset($e['href']) && $b['tag'] === 'a') {
            $href = trim((string)$e['href']);
            if (preg_match('/^\s*(javascript|data|vbscript):/i', $href)) json_out(['error' => 'That link address is not allowed.'], 422);
            $new = substr($new, 0, $b['start']) . no_php(set_attr($open, 'href', $href)) . substr($new, $b['innerStart']);
        }
    }
    if ($new === $src) json_out(['ok' => true, 'hash' => sha1($src), 'saved' => 0]);
    if ($info['type'] === 'post') $new = set_modified($new, gmdate('Y-m-d\TH:i:s\Z'));
    try {
        write_site_file($rel, $new, 'Edited "' . ($info['h1'] ?: $info['title']) . '" in the Visual Editor (' . count($edits) . ' change' . (count($edits) === 1 ? '' : 's') . ')');
    } catch (Throwable $e) {
        json_out(['error' => $e->getMessage()], 500);
    }
    sitemap_touch(page_url($rel));
    json_out(['ok' => true, 'hash' => sha1($new), 'saved' => count($edits)]);
}

if (isset($_GET['frame'])) {
    send_security_headers();
    $blocks = editable_blocks($src);
    $page = annotate($src, $blocks);
    $dir = dirname($path);
    $page = str_replace(['__DIR__', '__FILE__'], [var_export($dir, true), var_export($path, true)], $page);
    // No analytics, chat widgets or tracking from inside the editor.
    $page = preg_replace('#<script\b[^>]*(?:googletagmanager|leadconnector|msgsndr|connect\.facebook|clarity\.ms)[^>]*>\s*</script>#is', '', $page);
    $page = preg_replace('#<script\b[^>]*>(?:(?!</script>).)*(?:fbq\(|googletagmanager\.com/gtm\.js|clarity\(|LC_API)(?:(?!</script>).)*</script>#is', '', $page);
    $baseHref = '/' . (dirname($rel) === '.' ? '' : dirname($rel) . '/');
    $page = preg_replace('/<head\b[^>]*>/i', '$0<base href="' . h($baseHref) . '">', $page, 1);
    $css = '<style id="wpa-edit-css">[data-wpa]{cursor:text;transition:outline-color .1s}[data-wpa]:hover{outline:2px dashed rgba(34,113,177,.55);outline-offset:2px}img[data-wpa]{cursor:pointer}[data-wpa][contenteditable=true]{outline:2px solid #2271b1!important;outline-offset:2px;background:rgba(34,113,177,.04)}[data-wpa].wpa-changed{outline:2px solid #00a32a}</style>';
    $page = preg_replace('#</head>#i', $css . '</head>', $page, 1);
    $tmp = data_path('tmp/frame-' . bin2hex(random_bytes(6)) . '.php');
    file_put_contents($tmp, $page);
    $cwd = getcwd();
    chdir($dir);
    ob_start();
    try {
        (function () use ($tmp) { include $tmp; })();
    } finally {
        $html = ob_get_clean();
        @unlink($tmp);
        chdir($cwd);
    }
    http_response_code(200);
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    exit;
}

$back = 'post.php?post=' . rawurlencode($rel);
admin_header('Visual Editor: ' . ($info['h1'] ?: $info['title']), 'visual-editor');
?>
<div class="ve-bar">
  <a class="ve-back" href="<?= h($back) ?>" title="Back to the page settings">&larr;</a>
  <div class="ve-title"><b><?= h($info['h1'] ?: $info['title']) ?></b><span><?= h(page_url($rel)) ?></span></div>
  <div class="ve-tools" data-ve-tools>
    <button type="button" class="button" data-ve-cmd="bold" title="Bold"><b>B</b></button>
    <button type="button" class="button" data-ve-cmd="italic" title="Italic"><i>I</i></button>
    <button type="button" class="button" data-ve-cmd="createLink" title="Link">🔗</button>
    <button type="button" class="button" data-ve-cmd="unlink" title="Remove link">⛓︎̸</button>
    <button type="button" class="button" data-ve-cmd="removeFormat" title="Clear formatting">T̸</button>
    <label class="ve-href" hidden>Button link <input type="text" data-ve-href></label>
  </div>
  <div class="ve-device"><button type="button" class="button" data-ve-width="" title="Desktop">🖥</button><button type="button" class="button" data-ve-width="768" title="Tablet">▭</button><button type="button" class="button" data-ve-width="390" title="Mobile">▯</button></div>
  <span class="ve-status" data-ve-status>No changes</span>
  <a class="button" href="<?= h(page_url($rel)) ?>" target="_blank" rel="noopener">View</a>
  <button type="button" class="button button-primary" data-ve-save disabled>Save</button>
</div>
<div class="ve-help">Click any text to edit it. Click a picture to replace it or change its description. The site header and footer are edited under <a href="nav-menus.php">Appearance › Menus</a>.</div>
<div class="ve-stage"><iframe id="ve-frame" src="visual.php?post=<?= h(rawurlencode($rel)) ?>&amp;frame=1" title="Page preview" data-hash="<?= h(sha1($src)) ?>" data-save="visual.php?post=<?= h(rawurlencode($rel)) ?>"></iframe></div>
<?php
admin_footer();
