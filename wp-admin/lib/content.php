<?php
declare(strict_types=1);
// The site is flat PHP files exported from WordPress. "Posts" and "pages" are those files;
// everything here reads and edits them in place, keeping a revision of each file before a write.

const TEXT_TAGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'li', 'td', 'th', 'figcaption', 'blockquote', 'dt', 'dd', 'div', 'a', 'button', 'span'];
const BLOCK_TAGS = 'div|section|article|aside|nav|header|footer|main|p|h[1-6]|ul|ol|li|table|thead|tbody|tr|td|th|blockquote|figure|form|script|style|iframe|svg|video|noscript|select|textarea|img|picture|br|hr|details|dl|dt|dd';

function root_path(string $rel): string
{
    $rel = ltrim(str_replace('\\', '/', $rel), '/');
    if ($rel === '' || str_contains($rel, '..') || str_contains($rel, "\0")) throw new InvalidArgumentException('Bad path');
    return cfg('root') . '/' . $rel;
}

// Only real page files may be opened by id: a root *.php or lp/<name>/index.php.
function valid_page_rel(string $rel): bool
{
    return (bool)preg_match('#^([a-z0-9][a-z0-9._-]*\.php|lp/[a-z0-9_-]+/index\.php)$#i', $rel)
        && !in_array($rel, cfg('skip'), true) && is_file(cfg('root') . '/' . $rel);
}

function slug_of(string $rel): string
{
    if (preg_match('#^lp/([^/]+)/index\.php$#', $rel, $m)) return 'lp/' . $m[1] . '/';
    $s = preg_replace('/\.php$/', '', $rel);
    return $s === 'index' ? '' : $s;
}

function page_url(string $rel): string
{
    return rtrim(cfg('site_url'), '/') . '/' . slug_of($rel);
}

function sanitize_slug(string $s): string
{
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s);
    return trim(substr(trim($s, '-'), 0, 90), '-');
}

// ------------------------------------------------------------------ index

function page_files(): array
{
    $root = cfg('root');
    $out = [];
    foreach (glob($root . '/*.php') as $f) $out[] = basename($f);
    foreach (glob($root . '/lp/*/index.php') as $f) $out[] = substr($f, strlen($root) + 1);
    return array_values(array_filter($out, fn($r) => !in_array($r, cfg('skip'), true)));
}

function meta_content(string $head, string $key): string
{
    if (preg_match('/<meta\b(?=[^>]*\b(?:name|property)=["\']' . preg_quote($key, '/') . '["\'])[^>]*\bcontent=(["\'])(.*?)\1/is', $head, $m)) {
        return html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    return '';
}

function parse_page(string $src): array
{
    $headEnd = stripos($src, '</head>');
    $head = $headEnd ? substr($src, 0, $headEnd) : substr($src, 0, 30000);
    preg_match('/<title>(.*?)<\/title>/is', $head, $t);
    preg_match('/<link\b[^>]*rel=["\']canonical["\'][^>]*>/i', $head, $c);
    $canon = ($c && preg_match('/href=["\']([^"\']+)/', $c[0], $cm)) ? $cm[1] : '';
    if (!$canon && preg_match('/<link\b[^>]*href=["\']([^"\']+)["\'][^>]*rel=["\']canonical/i', $head, $cm)) $canon = $cm[1];
    $h1 = '';
    if (preg_match('/<h1\b[^>]*>(.*?)<\/h1>/is', $src, $hm)) $h1 = trim(html_entity_decode(strip_tags($hm[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $robots = meta_content($head, 'robots');
    $published = meta_content($head, 'article:published_time');
    $isPost = $published !== '' || meta_content($head, 'og:type') === 'article';
    preg_match_all('/<img\b/i', $src, $imgs);
    $body = body_range($src);
    $words = $body ? str_word_count(strip_tags(substr($src, $body[1], $body[2] - $body[1]))) : 0;
    return [
        'title'     => trim(html_entity_decode($t[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        'desc'      => meta_content($head, 'description'),
        'canonical' => $canon,
        'noindex'   => stripos($robots, 'noindex') !== false,
        'h1'        => $h1,
        'type'      => $isPost ? 'post' : 'page',
        'published' => $published,
        'modified'  => meta_content($head, 'article:modified_time'),
        'section'   => meta_content($head, 'article:section'),
        'image'     => meta_content($head, 'og:image'),
        'has_body'  => $body !== null,
        'words'     => $words,
        'images'    => count($imgs[0]),
    ];
}

// Every page file with its parsed details, cached by mtime so the lists stay fast.
function site_index(bool $fresh = false): array
{
    $cacheFile = data_path('index-cache.json');
    $cache = $fresh ? [] : read_json($cacheFile);
    $out = [];
    $dirty = false;
    foreach (page_files() as $rel) {
        $path = cfg('root') . '/' . $rel;
        $key = filemtime($path) . ':' . filesize($path);
        if (($cache[$rel]['_k'] ?? '') !== $key) {
            $src = (string)file_get_contents($path);
            if (stripos($src, '<title') === false) continue;
            $cache[$rel] = parse_page($src) + ['_k' => $key];
            $dirty = true;
        }
        $row = $cache[$rel];
        $row['file'] = $rel;
        $row['slug'] = slug_of($rel);
        $row['mtime'] = filemtime($path);
        if (str_starts_with($rel, 'category-')) $row['type'] = 'category';
        $out[$rel] = $row;
    }
    if ($dirty || count($cache) !== count($out)) write_json($cacheFile, array_intersect_key($cache, $out));
    return $out;
}

function categories(): array
{
    $cats = [];
    foreach (site_index() as $rel => $p) {
        if ($p['type'] !== 'category' || str_contains($rel, '-page-')) continue;
        $slug = substr(slug_of($rel), 9);
        $name = $p['h1'] ?: preg_replace('/\s*[|\-–].*$/', '', $p['title']);
        $name = preg_replace('/^(Category|Archives?):\s*/i', '', $name);
        $cats[$slug] = ['slug' => $slug, 'name' => $name ?: ucwords(str_replace('-', ' ', $slug)), 'file' => $rel, 'desc' => $p['desc']];
    }
    return $cats;
}

// ------------------------------------------------------------------ HTML ranges

// Locate the element whose "<tag" starts at $pos: [start, innerStart, innerEnd, end] or null.
function element_at(string $s, int $pos): ?array
{
    if (!preg_match('/\G<([a-zA-Z][a-zA-Z0-9]*)\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/', $s, $m, 0, $pos)) return null;
    $tag = strtolower($m[1]);
    $innerStart = $pos + strlen($m[0]);
    if (in_array($tag, ['img', 'br', 'hr', 'input', 'meta', 'link', 'source'], true)) return [$pos, $innerStart, $innerStart, $innerStart];
    $depth = 1;
    if (!preg_match_all('/<(\/?)' . $tag . '\b[^>]*>/i', $s, $all, PREG_OFFSET_CAPTURE | PREG_SET_ORDER, $innerStart)) return null;
    foreach ($all as $t) {
        if ($t[1][0] === '/') $depth--;
        elseif (!str_ends_with($t[0][0], '/>')) $depth++;
        if ($depth === 0) return [$pos, $innerStart, $t[0][1], $t[0][1] + strlen($t[0][0])];
    }
    return null;
}

// The post body container: [start, innerStart, innerEnd, end] or null.
function body_range(string $src): ?array
{
    $p = strpos($src, cfg('body_open'));
    return $p === false ? null : element_at($src, $p);
}

// Regions inside which nothing is editable: PHP, scripts, styles, comments, svg, the head.
function dead_zones(string $s): array
{
    $z = [];
    $bodyAt = stripos($s, '<body');
    $z[] = [0, $bodyAt === false ? 0 : $bodyAt];
    foreach (['/<\?(?:php|=)?.*?(?:\?>|\z)/s', '/<script\b.*?<\/script>/is', '/<style\b.*?<\/style>/is', '/<!--.*?-->/s', '/<svg\b.*?<\/svg>/is', '/<noscript\b.*?<\/noscript>/is', '/<textarea\b.*?<\/textarea>/is', '/<select\b.*?<\/select>/is'] as $re) {
        preg_match_all($re, $s, $m, PREG_OFFSET_CAPTURE);
        foreach ($m[0] as $x) $z[] = [$x[1], $x[1] + strlen($x[0])];
    }
    usort($z, fn($a, $b) => $a[0] <=> $b[0]);
    return $z;
}

function in_zone(array $zones, int $pos): bool
{
    foreach ($zones as [$a, $b]) {
        if ($a > $pos) return false;
        if ($pos < $b) return true;
    }
    return false;
}

// Text elements the visual editor may change, outermost first and never nested:
// [id => ['tag','start','innerStart','innerEnd','end']] plus images as tag 'img'.
function editable_blocks(string $s): array
{
    $zones = dead_zones($s);
    $cands = [];
    preg_match_all('/<(' . implode('|', TEXT_TAGS) . '|img)\b/i', $s, $m, PREG_OFFSET_CAPTURE);
    foreach ($m[0] as $i => $x) {
        $pos = $x[1];
        if (in_zone($zones, $pos)) continue;
        $tag = strtolower($m[1][$i][0]);
        $el = element_at($s, $pos);
        if (!$el) continue;
        if ($tag !== 'img') {
            $inner = substr($s, $el[1], $el[2] - $el[1]);
            if (trim(html_entity_decode(strip_tags($inner))) === '' || str_contains($inner, '<?')) continue;
            if (preg_match('/<(?:' . BLOCK_TAGS . ')\b/i', $inner)) continue;
            // An inline element only counts when it is the whole text unit (a button or stand-alone link).
            if (in_array($tag, ['span', 'a', 'button'], true) && !preg_match('/\b(?:btn|button|cta|tcb-button|thrv-inline-text|tve_btn)/i', substr($s, $el[0], $el[1] - $el[0]))) continue;
        }
        $cands[] = ['tag' => $tag, 'start' => $el[0], 'innerStart' => $el[1], 'innerEnd' => $el[2], 'end' => $el[3]];
    }
    usort($cands, fn($a, $b) => $a['start'] <=> $b['start'] ?: $b['end'] <=> $a['end']);
    $out = [];
    $coverEnd = -1;
    foreach ($cands as $c) {
        if ($c['start'] < $coverEnd) continue;
        $out[] = $c;
        if ($c['tag'] !== 'img') $coverEnd = $c['end'];
    }
    return $out;
}

function annotate(string $s, array $blocks): string
{
    for ($i = count($blocks) - 1; $i >= 0; $i--) {
        $b = $blocks[$i];
        $at = $b['start'] + 1 + strlen($b['tag']);
        $s = substr($s, 0, $at) . ' data-wpa="' . $i . '"' . substr($s, $at);
    }
    return $s;
}

function set_attr(string $tag, string $name, ?string $value): string
{
    $re = '/(\s)' . preg_quote($name, '/') . '\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i';
    if ($value === null) return preg_replace($re, '', $tag);
    $attr = $name . '="' . h($value) . '"';
    if (preg_match($re, $tag)) return preg_replace_callback($re, fn($m) => $m[1] . $attr, $tag, 1);
    $close = str_ends_with($tag, '/>') ? '/>' : '>';
    return rtrim(substr($tag, 0, -strlen($close))) . ' ' . $attr . $close;
}

function get_attr(string $tag, string $name): ?string
{
    if (preg_match('/\s' . preg_quote($name, '/') . '\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $tag, $m)) {
        return html_entity_decode($m[1] !== '' ? $m[1] : ($m[2] ?? $m[3] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    return null;
}

// ------------------------------------------------------------------ sanitizing

// Strip PHP always; for users without unfiltered_html also scripts, event handlers and foreign embeds.
function clean_html(string $html, bool $unfiltered): string
{
    if (!$unfiltered && class_exists('Dom\HTMLDocument')) {
        $doc = Dom\HTMLDocument::createFromString('<!DOCTYPE html><html><body>' . $html . '</body></html>', LIBXML_NOERROR);
        $kill = [];
        foreach ($doc->body->getElementsByTagName('*') as $el) {
            $n = strtolower($el->localName);
            if (in_array($n, ['script', 'object', 'embed', 'base', 'meta', 'link', 'form', 'input'], true)) { $kill[] = $el; continue; }
            if ($n === 'iframe' && !preg_match('#^https://(www\.)?(youtube(-nocookie)?\.com|player\.vimeo\.com|www\.google\.com/maps|play\.gumlet\.io)/#', (string)$el->getAttribute('src'))) { $kill[] = $el; continue; }
            foreach (iterator_to_array($el->attributes) as $a) {
                $an = strtolower($a->name);
                if (str_starts_with($an, 'on') || (in_array($an, ['href', 'src', 'action', 'formaction', 'xlink:href'], true) && preg_match('/^\s*(javascript|data|vbscript):/i', $a->value) && !preg_match('/^\s*data:image\//i', $a->value))) {
                    $el->removeAttribute($a->name);
                }
            }
        }
        foreach ($kill as $el) $el->remove();
        $html = $doc->body->innerHTML;
    }
    return no_php($html);
}

function no_php(string $s): string
{
    return str_replace('<?', '&lt;?', $s);
}

// ------------------------------------------------------------------ writing files with revisions

function revision_dir(string $rel): string
{
    return data_path('revisions/' . str_replace('/', '__', $rel));
}

function save_revision(string $rel): void
{
    $path = root_path($rel);
    if (!is_file($path)) return;
    $dir = revision_dir($rel);
    if (!is_dir($dir)) mkdir($dir, 0700, true);
    $u = current_user();
    copy($path, $dir . '/' . date('Ymd-His') . '-' . sanitize_login($u['login'] ?? 'system') . '.php');
    $all = glob($dir . '/*.php');
    sort($all);
    foreach (array_slice($all, 0, max(0, count($all) - 40)) as $old) unlink($old);
}

function revisions(string $rel): array
{
    $files = glob(revision_dir($rel) . '/*.php') ?: [];
    rsort($files);
    return array_map(function ($f) {
        preg_match('/^(\d{8}-\d{6})-(.*)\.php$/', basename($f), $m);
        return ['id' => basename($f), 'time' => DateTime::createFromFormat('Ymd-His', $m[1] ?? '')?->getTimestamp() ?: filemtime($f), 'user' => $m[2] ?? '', 'size' => filesize($f)];
    }, $files);
}

function write_site_file(string $rel, string $text, string $why): void
{
    $path = root_path($rel);
    if (str_ends_with($rel, '.php') && substr_count($text, '<?') !== substr_count(is_file($path) ? (string)file_get_contents($path) : $text, '<?')) {
        throw new RuntimeException('Refusing to save: the edit would change PHP code in ' . $rel);
    }
    save_revision($rel);
    atomic_write($path, $text);
    if (function_exists('opcache_invalidate')) @opcache_invalidate($path, true);
    log_activity($why);
}

// ------------------------------------------------------------------ SEO fields in <head>

function set_meta(string $src, string $key, string $value, bool $property): string
{
    $headEnd = stripos($src, '</head>') ?: 0;
    $head = substr($src, 0, $headEnd);
    $re = '/<meta\b(?=[^>]*\b(?:name|property)=["\']' . preg_quote($key, '/') . '["\'])[^>]*>/i';
    $esc = h($value);
    if (preg_match($re, $head, $m, PREG_OFFSET_CAPTURE)) {
        $new = set_attr($m[0][0], 'content', $value);
        $head = substr($head, 0, $m[0][1]) . $new . substr($head, $m[0][1] + strlen($m[0][0]));
    } elseif ($value !== '' && preg_match('/<\/title>/i', $head, $t, PREG_OFFSET_CAPTURE)) {
        $at = $t[0][1] + strlen($t[0][0]);
        $head = substr($head, 0, $at) . "\n<meta " . ($property ? 'property' : 'name') . '="' . h($key) . '" content="' . $esc . '"/>' . substr($head, $at);
    }
    return $head . substr($src, $headEnd);
}

function set_title(string $src, string $title): string
{
    return preg_replace_callback('/<title>.*?<\/title>/is', fn() => '<title>' . h($title) . '</title>', $src, 1);
}

// Replace a JSON string value inside the page's ld+json blocks.
function swap_jsonld(string $src, string $old, string $new): string
{
    if ($old === '' || $old === $new) return $src;
    $o = substr(json_encode($old, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 1, -1);
    $n = substr(json_encode($new, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 1, -1);
    $n = no_php($n);
    return preg_replace_callback('/<script\b[^>]*application\/ld\+json[^>]*>.*?<\/script>/is', fn($m) => str_replace(['"' . $o . '"', '"' . str_replace('/', '\/', $o) . '"'], '"' . $n . '"', $m[0]), $src);
}

function apply_seo(string $src, array $seo): string
{
    $cur = parse_page($src);
    $changed = fn($k, $curVal) => isset($seo[$k]) && $seo[$k] !== $curVal;
    if ($changed('title', $cur['title']) && $seo['title'] !== '') {
        $src = set_title($src, $seo['title']);
        foreach (['og:title' => true, 'twitter:title' => false] as $k => $prop) {
            if (meta_content($src, $k) !== '' || $k === 'og:title') $src = set_meta($src, $k, $seo['title'], $prop);
        }
    }
    if ($changed('desc', $cur['desc'])) {
        $src = set_meta($src, 'description', $seo['desc'], false);
        foreach (['og:description' => true, 'twitter:description' => false] as $k => $prop) {
            if (meta_content($src, $k) !== '') $src = set_meta($src, $k, $seo['desc'], $prop);
        }
        $src = swap_jsonld($src, $cur['desc'], $seo['desc']);
    }
    if ($changed('noindex', $cur['noindex'])) {
        $robots = $seo['noindex'] ? 'noindex, follow' : 'index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large';
        $src = set_meta($src, 'robots', $robots, false);
    }
    if (!empty($seo['image']) && abs_url($seo['image']) !== $cur['image']) {
        $abs = abs_url($seo['image']);
        foreach (['og:image' => true, 'og:image:secure_url' => true, 'twitter:image' => false] as $k => $prop) {
            if (meta_content($src, $k) !== '' || $k === 'og:image') $src = set_meta($src, $k, $abs, $prop);
        }
        $src = swap_jsonld($src, $cur['image'], $abs);
        if ($dim = image_dims($abs)) {
            $src = set_meta($src, 'og:image:width', (string)$dim[0], true);
            $src = set_meta($src, 'og:image:height', (string)$dim[1], true);
        }
    }
    if (!empty($seo['h1']) && $cur['h1'] !== '' && $seo['h1'] !== $cur['h1']) {
        $src = set_h1($src, $cur['h1'], $seo['h1']);
        $src = swap_jsonld($src, $cur['h1'], $seo['h1']);
    }
    return $src;
}

function set_h1(string $src, string $old, string $new): string
{
    if (!preg_match('/<h1\b/i', $src, $m, PREG_OFFSET_CAPTURE)) return $src;
    $el = element_at($src, $m[0][1]);
    if (!$el) return $src;
    $inner = substr($src, $el[1], $el[2] - $el[1]);
    $plain = trim(strip_tags($inner));
    $newInner = $plain !== '' && str_contains($inner, $plain) ? str_replace($plain, h($new), $inner) : h($new);
    if ($newInner === $inner) $newInner = preg_replace('/>([^<>]*\S[^<>]*)</', '>' . h($new) . '<', $inner, 1) ?? $inner;
    return substr($src, 0, $el[1]) . $newInner . substr($src, $el[2]);
}

function set_modified(string $src, string $iso): string
{
    foreach (['article:modified_time', 'og:updated_time'] as $k) {
        if (meta_content($src, $k) !== '') $src = set_meta($src, $k, $iso, true);
    }
    return preg_replace('/("dateModified"\s*:\s*")[^"]*"/', '${1}' . $iso . '"', $src);
}

function abs_url(string $u): string
{
    if (preg_match('#^https?://#', $u)) return $u;
    return rtrim(cfg('site_url'), '/') . '/' . ltrim($u, '/');
}

function local_rel(string $url): ?string
{
    $u = preg_replace('#^' . preg_quote(rtrim(cfg('site_url'), '/'), '#') . '/#', '', $url);
    $u = preg_replace('#^https?://(www\.)?' . preg_quote(preg_replace('#^https?://(www\.)?#', '', cfg('site_url')), '#') . '/#', '', $u);
    if (preg_match('#^https?://#', $u)) return null;
    return ltrim((string)preg_replace('/[?#].*$/s', '', $u), '/');
}

function image_dims(string $url): ?array
{
    $rel = local_rel($url);
    if ($rel === null || str_contains($rel, '..')) return null;
    $p = cfg('root') . '/' . $rel;
    $d = is_file($p) ? @getimagesize($p) : false;
    return $d ? [$d[0], $d[1]] : null;
}

// ------------------------------------------------------------------ sitemap, listings, scheduler

function sitemap_has(string $url): bool
{
    $p = cfg('root') . '/' . cfg('sitemap');
    return is_file($p) && str_contains((string)file_get_contents($p), '<loc>' . $url . '</loc>');
}

function sitemap_add(string $url, string $image = ''): void
{
    $rel = cfg('sitemap');
    $p = root_path($rel);
    if (!is_file($p) || sitemap_has($url)) return;
    $xml = (string)file_get_contents($p);
    $entry = "  <url>\n    <loc>" . h($url) . "</loc>\n    <lastmod>" . date('Y-m-d') . "</lastmod>\n    <priority>0.7</priority>\n"
        . ($image ? "    <image:image>\n      <image:loc>" . h(abs_url($image)) . "</image:loc>\n    </image:image>\n" : '') . "  </url>\n";
    write_site_file($rel, str_replace('</urlset>', $entry . '</urlset>', $xml), "Sitemap: added $url");
}

function sitemap_remove(string $url): void
{
    $rel = cfg('sitemap');
    $p = root_path($rel);
    if (!is_file($p) || !sitemap_has($url)) return;
    $xml = (string)file_get_contents($p);
    $new = preg_replace('#[ \t]*<url>\s*<loc>' . preg_quote(h($url), '#') . '</loc>.*?</url>\s*#s', '', $xml, 1);
    write_site_file($rel, $new, "Sitemap: removed $url");
}

function sitemap_touch(string $url): void
{
    $rel = cfg('sitemap');
    $p = root_path($rel);
    if (!is_file($p)) return;
    $xml = (string)file_get_contents($p);
    $new = preg_replace('#(<loc>' . preg_quote(h($url), '#') . '</loc>\s*<lastmod>)[^<]*#', '${1}' . date('Y-m-d'), $xml, 1);
    if ($new !== $xml) {
        atomic_write($p, $new);
    }
}

function scheduler_manifest(): array
{
    return read_json(cfg('scheduler') . '/manifest.json', ['posts' => []]);
}

function save_scheduler_manifest(array $m): void
{
    write_json(cfg('scheduler') . '/manifest.json', $m);
}

function scheduled_posts(): array
{
    $out = [];
    foreach (scheduler_manifest()['posts'] ?? [] as $p) {
        $dest = $p['files'][0]['dest'] ?? ($p['slug'] . '.php');
        if (is_file(cfg('root') . '/' . $dest)) continue;
        $p['dest'] = $dest;
        $p['src'] = cfg('scheduler') . '/' . ($p['files'][0]['src'] ?? '');
        $out[$p['slug']] = $p;
    }
    uasort($out, fn($a, $b) => strcmp($a['publishAt'], $b['publishAt']));
    return $out;
}

// Listing blocks (<article ...>) that point at a slug, in the blog index and category pages.
function listing_blocks(string $src, string $slug): array
{
    $out = [];
    preg_match_all('/<article\b[^>]*>/i', $src, $m, PREG_OFFSET_CAPTURE);
    foreach ($m[0] as $x) {
        $el = element_at($src, $x[1]);
        if (!$el) continue;
        $html = substr($src, $el[0], $el[3] - $el[0]);
        if (str_contains($x[0], 'data-post-slug="' . $slug . '"') || preg_match('/href="(?:\.\/|\/|' . preg_quote(rtrim(cfg('site_url'), '/'), '/') . '\/)?' . preg_quote($slug, '/') . '(?:#[^"]*)?"/', $html)) {
            $out[] = $el;
        }
    }
    return $out;
}

function listing_files(): array
{
    $files = [cfg('blog_index')];
    foreach (site_index() as $rel => $p) if ($p['type'] === 'category') $files[] = $rel;
    return array_values(array_unique(array_filter($files, fn($f) => is_file(cfg('root') . '/' . $f))));
}

// ------------------------------------------------------------------ posts: create / trash / restore

function template_post(): array
{
    $slug = cfg('post_template');
    $file = cfg('root') . '/' . $slug . '.php';
    if (!is_file($file)) throw new RuntimeException("Post template $slug.php is missing");
    $src = (string)file_get_contents($file);
    $info = parse_page($src);
    $card = '';
    $cardFile = cfg('scheduler') . '/cards/' . $slug . '.html';
    if (is_file($cardFile)) $card = (string)file_get_contents($cardFile);
    else {
        $blog = (string)file_get_contents(root_path(cfg('blog_index')));
        foreach (listing_blocks($blog, $slug) as $el) { $card = substr($blog, $el[0], $el[3] - $el[0]); break; }
    }
    return ['slug' => $slug, 'src' => $src, 'info' => $info, 'card' => $card];
}

function build_jsonld(array $p): string
{
    $url = page_url($p['slug'] . '.php');
    $site = rtrim(cfg('site_url'), '/');
    $graph = [
        array_filter([
            '@type' => 'BlogPosting', '@id' => $url . '#article',
            'isPartOf' => ['@type' => 'WebPage', '@id' => $url],
            'headline' => $p['title'], 'description' => $p['desc'], 'mainEntityOfPage' => $url,
            'datePublished' => $p['date'], 'dateModified' => $p['date'], 'inLanguage' => 'en-US',
            'articleSection' => $p['category_name'] ?: null, 'wordCount' => str_word_count(strip_tags($p['body'])),
            'author' => ['@type' => 'Organization', 'name' => setting('blogname'), 'url' => $site . '/'],
            'publisher' => ['@type' => 'Organization', 'name' => setting('blogname'), 'url' => $site . '/'],
            'image' => $p['image'] ? ['@type' => 'ImageObject', 'url' => abs_url($p['image'])] : null,
        ]),
        ['@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => $site . '/blog'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $p['title'], 'item' => $url],
        ]],
    ];
    $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return '<script type="application/ld+json">' . "\n" . no_php(str_replace('</', '<\/', $json)) . "\n</script>";
}

// $p: slug, title, seo_title, desc, body (clean HTML), image, image_alt, category (slug), date (ISO)
function build_post_file(array $p, array $tpl): string
{
    $src = $tpl['src'];
    $t = $tpl['info'];
    $cats = categories();
    $p['category_name'] = $cats[$p['category']]['name'] ?? '';
    $body = body_range($src);
    if (!$body) throw new RuntimeException('Template post has no body container');
    $src = substr($src, 0, $body[1]) . "\n" . $p['body'] . "\n" . substr($src, $body[2]);
    $src = preg_replace_callback('/<script\b[^>]*application\/ld\+json[^>]*>.*?<\/script>/is', fn() => build_jsonld($p), $src, 1);
    $src = apply_seo($src, ['title' => $p['seo_title'] ?: $p['title'], 'desc' => $p['desc'], 'h1' => $p['title']] + ($p['image'] ? ['image' => $p['image']] : []));
    if ($p['image_alt'] !== '') $src = set_meta($src, 'og:image:alt', $p['image_alt'], true);
    // Breadcrumbs and anything else that still names the template post.
    if ($t['h1'] !== '') $src = str_replace(h($t['h1']), h($p['title']), $src);
    if ($t['title'] !== '') $src = str_replace(h($t['title']), h($p['seo_title'] ?: $p['title']), $src);
    // The template's own pictures (hero background, thumbnail variables) become the new featured image.
    if ($p['image'] !== '') {
        $img = local_rel(abs_url($p['image'])) ?? $p['image'];
        $src = preg_replace('#wp-content/uploads/[^"\'()\s]*' . preg_quote($tpl['slug'], '#') . '[^"\'()\s]*#', $img, $src);
    }
    $tplUrl = page_url($tpl['slug'] . '.php');
    $src = str_replace($tplUrl, page_url($p['slug'] . '.php'), $src);
    $src = str_replace('"' . $tpl['slug'] . '"', '"' . $p['slug'] . '"', $src);
    foreach (['article:published_time', 'article:modified_time', 'og:updated_time'] as $k) $src = set_meta($src, $k, $p['date'], true);
    if ($t['section'] !== '' || $p['category_name'] !== '') $src = set_meta($src, 'article:section', $p['category_name'], true);
    // The visible byline date, e.g. "December 10, 2026".
    if ($t['published'] !== '') {
        $old = date('F j, Y', strtotime($t['published']));
        $src = str_replace('>' . $old . '<', '>' . date('F j, Y', strtotime($p['date'])) . '<', $src);
    }
    return no_php_outside($src, $tpl['src']);
}

// Guard: generated files must carry exactly the template's PHP, nothing more.
function no_php_outside(string $new, string $tpl): string
{
    if (substr_count($new, '<?') !== substr_count($tpl, '<?')) throw new RuntimeException('Generated post would contain PHP code');
    return $new;
}

function build_card(array $p, array $tpl): string
{
    $card = $tpl['card'];
    if ($card === '') return '';
    $t = $tpl['info'];
    $cats = categories();
    $card = str_replace(['data-post-slug="' . $tpl['slug'] . '"', 'href="' . $tpl['slug'] . '"', 'href="' . $tpl['slug'] . '#'], ['data-post-slug="' . $p['slug'] . '"', 'href="' . $p['slug'] . '"', 'href="' . $p['slug'] . '#'], $card);
    if ($t['h1'] !== '') $card = str_replace(h($t['h1']), h($p['title']), $card);
    if ($t['image'] !== '' && $p['image'] !== '') {
        $oldRel = local_rel($t['image']);
        $newRel = local_rel(abs_url($p['image'])) ?? $p['image'];
        if ($oldRel) $card = str_replace($oldRel, $newRel, $card);
    }
    $sec = element_at($card, (int)strpos($card, '<section'));
    if ($sec && strpos($card, '<section') !== false) {
        $excerpt = '<p>' . h($p['desc']) . ' <a class="more-link" href="' . h($p['slug']) . '">...</a></p>';
        $card = substr($card, 0, $sec[1]) . "\n" . $excerpt . "\n" . substr($card, $sec[2]);
    }
    if ($p['category'] && isset($cats[$p['category']]) && preg_match('/href="category-([a-z0-9-]+)"\s*title="([^"]*)"([^>]*)>([^<]*)</', $card, $m)) {
        $c = $cats[$p['category']];
        $card = str_replace($m[0], 'href="category-' . $c['slug'] . '" title="' . h($c['name']) . '"' . $m[3] . '>' . h($c['name']) . '<', $card);
        $card = preg_replace('/\bcategory-' . preg_quote($m[1], '/') . '\b(?=[^"]*"[^>]*>)/', 'category-' . $c['slug'], $card, 1);
    }
    $id = 90000 + crc32($p['slug']) % 9999;
    $card = preg_replace('/\b(post-|#post-|more-)\d{3,6}\b/', '${1}' . $id, $card);
    $card = preg_replace('/\b(data-id=")\d+/', '${1}' . $id, $card);
    return no_php($card);
}

function publish_post_now(array $p): void
{
    $tpl = template_post();
    $rel = $p['slug'] . '.php';
    if (is_file(root_path($rel))) throw new RuntimeException('A page with that permalink already exists.');
    write_site_file($rel, build_post_file($p, $tpl), 'Published post "' . $p['title'] . '"');
    $card = build_card($p, $tpl);
    $blogRel = cfg('blog_index');
    $blog = (string)file_get_contents(root_path($blogRel));
    $marker = cfg('blog_marker');
    if ($card !== '' && str_contains($blog, $marker) && !str_contains($blog, 'data-post-slug="' . $p['slug'] . '"')) {
        write_site_file($blogRel, str_replace($marker, $marker . "\n" . $card, $blog), 'Blog index: listed "' . $p['title'] . '"');
    }
    sitemap_add(page_url($rel), $p['image']);
}

function schedule_post(array $p, string $atIso): void
{
    $sched = cfg('scheduler');
    if (!is_dir($sched) || !is_writable($sched . '/manifest.json')) throw new RuntimeException('The blog scheduler queue is not writable, so posts cannot be scheduled.');
    $tpl = template_post();
    $m = scheduler_manifest();
    foreach ($m['posts'] as $q) if ($q['slug'] === $p['slug']) throw new RuntimeException('That permalink is already scheduled.');
    if (is_file(root_path($p['slug'] . '.php'))) throw new RuntimeException('A page with that permalink already exists.');
    atomic_write("$sched/posts/{$p['slug']}.php", build_post_file($p, $tpl));
    atomic_write("$sched/cards/{$p['slug']}.html", build_card($p, $tpl));
    $m['posts'][] = [
        'slug' => $p['slug'], 'title' => $p['title'], 'url' => page_url($p['slug'] . '.php'), 'publishAt' => $atIso,
        'files' => [['src' => "posts/{$p['slug']}.php", 'dest' => "{$p['slug']}.php"]], 'card' => "cards/{$p['slug']}.html",
        'metaTitle' => $p['seo_title'] ?: $p['title'], 'metaDescription' => $p['desc'], 'addedBy' => 'wp-admin',
    ];
    save_scheduler_manifest($m);
    log_activity('Scheduled post "' . $p['title'] . '" for ' . $atIso);
}

function unschedule(string $slug): ?array
{
    $m = scheduler_manifest();
    $found = null;
    $m['posts'] = array_values(array_filter($m['posts'], function ($q) use ($slug, &$found) {
        if ($q['slug'] === $slug) { $found = $q; return false; }
        return true;
    }));
    if ($found) save_scheduler_manifest($m);
    return $found;
}

// Move a page or post out of the site: file, listing cards and sitemap entry. Restorable from Trash.
function trash_page(string $rel): void
{
    $slug = slug_of($rel);
    $url = page_url($rel);
    $idx = site_index()[$rel] ?? [];
    $rec = ['file' => $rel, 'slug' => $slug, 'type' => $idx['type'] ?? 'page', 'title' => ($idx['h1'] ?? '') ?: ($idx['title'] ?? $slug), 'time' => time(), 'user' => current_user()['login'] ?? '', 'cards' => [], 'sitemap' => sitemap_has($url), 'manifest' => null];
    $id = date('YmdHis') . '-' . str_replace('/', '_', $slug ?: 'index');
    $dir = data_path("trash/$id");
    mkdir($dir, 0700, true);
    if ($slug !== '' && !str_starts_with($slug, 'lp/')) {
        foreach (listing_files() as $lf) {
            if ($lf === $rel) continue;
            $src = (string)file_get_contents(root_path($lf));
            $blocks = listing_blocks($src, $slug);
            if (!$blocks) continue;
            foreach (array_reverse($blocks) as $el) {
                $rec['cards'][] = ['file' => $lf, 'html' => substr($src, $el[0], $el[3] - $el[0]), 'before' => substr($src, max(0, $el[0] - 300), min(300, $el[0]))];
                $src = substr($src, 0, $el[0]) . substr($src, $el[3]);
            }
            write_site_file($lf, $src, "Removed listing of $slug from $lf");
        }
    }
    $rec['manifest'] = unschedule($slug);
    if ($rec['sitemap']) sitemap_remove($url);
    save_revision($rel);
    rename(root_path($rel), "$dir/page.php");
    write_json("$dir/record.json", $rec);
    log_activity('Moved "' . $rec['title'] . '" to the Trash');
}

function trash_items(): array
{
    $out = [];
    foreach (glob(cfg('data') . '/trash/*/record.json') ?: [] as $f) {
        $r = read_json($f);
        $r['id'] = basename(dirname($f));
        $out[$r['id']] = $r;
    }
    krsort($out);
    return $out;
}

function restore_trash(string $id): void
{
    if (!preg_match('/^[\w.-]+$/', $id)) throw new InvalidArgumentException('Bad id');
    $dir = cfg('data') . "/trash/$id";
    $r = read_json("$dir/record.json");
    if (!$r || !is_file("$dir/page.php")) throw new RuntimeException('Trash item not found');
    if (is_file(root_path($r['file']))) throw new RuntimeException('A page with that permalink exists again; rename it first.');
    rename("$dir/page.php", root_path($r['file']));
    foreach (array_reverse($r['cards']) as $c) {
        $src = (string)file_get_contents(root_path($c['file']));
        $at = $c['before'] !== '' ? strpos($src, $c['before']) : false;
        $at = $at === false ? (str_contains($src, cfg('blog_marker')) ? strpos($src, cfg('blog_marker')) + strlen(cfg('blog_marker')) : false) : $at + strlen($c['before']);
        if ($at !== false) write_site_file($c['file'], substr($src, 0, $at) . $c['html'] . substr($src, $at), "Restored listing in {$c['file']}");
    }
    if ($r['sitemap']) sitemap_add(page_url($r['file']));
    if ($r['manifest']) {
        $m = scheduler_manifest();
        $m['posts'][] = $r['manifest'];
        save_scheduler_manifest($m);
    }
    rrmdir($dir);
    log_activity('Restored "' . $r['title'] . '" from the Trash');
}

function delete_trash(string $id): void
{
    if (!preg_match('/^[\w.-]+$/', $id)) throw new InvalidArgumentException('Bad id');
    $r = read_json(cfg('data') . "/trash/$id/record.json");
    rrmdir(cfg('data') . "/trash/$id");
    log_activity('Deleted "' . ($r['title'] ?? $id) . '" permanently');
}

function rrmdir(string $d): void
{
    if (!is_dir($d)) return;
    foreach (array_diff(scandir($d), ['.', '..']) as $f) is_dir("$d/$f") ? rrmdir("$d/$f") : unlink("$d/$f");
    rmdir($d);
}

// ------------------------------------------------------------------ drafts

function drafts(): array
{
    $out = [];
    foreach (glob(cfg('data') . '/drafts/*.json') ?: [] as $f) {
        $d = read_json($f);
        $d['id'] = basename($f, '.json');
        $out[$d['id']] = $d;
    }
    uasort($out, fn($a, $b) => ($b['modified'] ?? 0) <=> ($a['modified'] ?? 0));
    return $out;
}

function save_draft(array $d): string
{
    $id = $d['id'] ?? '';
    if (!preg_match('/^[a-z0-9]{12}$/', $id)) $id = bin2hex(random_bytes(6));
    $d['id'] = $id;
    $d['modified'] = time();
    $d['author'] = $d['author'] ?? (current_user()['login'] ?? '');
    write_json(data_path("drafts/$id.json"), $d);
    return $id;
}

function delete_draft(string $id): void
{
    if (preg_match('/^[a-z0-9]{12}$/', $id)) @unlink(cfg('data') . "/drafts/$id.json");
}

// ------------------------------------------------------------------ media

const MEDIA_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'pdf', 'mp4', 'webm'];

function media_items(): array
{
    $base = cfg('root') . '/' . cfg('uploads');
    if (!is_dir($base)) return [];
    $out = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $name = $f->getFilename();
        $ext = strtolower($f->getExtension());
        if (!in_array($ext, MEDIA_EXT, true)) continue;
        if (preg_match('/-\d{2,4}x\d{2,4}\.[a-z]+$/i', $name) || str_contains($f->getPathname(), '/elementor/') || str_contains($f->getPathname(), '/thrive')) continue;
        $rel = cfg('uploads') . substr($f->getPathname(), strlen($base));
        $out[] = ['rel' => $rel, 'name' => $name, 'ext' => $ext, 'size' => $f->getSize(), 'mtime' => $f->getMTime(), 'type' => in_array($ext, ['pdf'], true) ? 'document' : (in_array($ext, ['mp4', 'webm'], true) ? 'video' : 'image')];
    }
    usort($out, fn($a, $b) => $b['mtime'] <=> $a['mtime']);
    return $out;
}

function valid_media_rel(string $rel): bool
{
    return str_starts_with($rel, cfg('uploads') . '/') && !str_contains($rel, '..') && in_array(strtolower(pathinfo($rel, PATHINFO_EXTENSION)), MEDIA_EXT, true) && is_file(cfg('root') . '/' . $rel);
}

function media_usage(string $rel): array
{
    $needle = basename($rel);
    $used = [];
    foreach (array_merge(page_files(), array_keys(cfg('menu_files'))) as $f) {
        $p = cfg('root') . '/' . $f;
        if (is_file($p) && str_contains((string)file_get_contents($p), $needle)) $used[] = $f;
    }
    return $used;
}

function handle_upload(array $file): array
{
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK) throw new RuntimeException('Upload failed (error ' . ($file['error'] ?? '?') . ').');
    if ($file['size'] > 20 * 1024 * 1024) throw new RuntimeException('Files must be 20 MB or smaller.');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $ext = $ext === 'jpeg' ? 'jpg' : $ext;
    $mimes = ['jpg' => ['image/jpeg'], 'png' => ['image/png'], 'gif' => ['image/gif'], 'webp' => ['image/webp'], 'avif' => ['image/avif'], 'pdf' => ['application/pdf'], 'mp4' => ['video/mp4'], 'webm' => ['video/webm']];
    if (!isset($mimes[$ext])) throw new RuntimeException('Sorry, this file type is not permitted. Allowed: ' . implode(', ', array_keys($mimes)) . '.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, $mimes[$ext], true)) throw new RuntimeException("The file's content ($mime) does not match its extension.");
    if (in_array($ext, ['jpg', 'png', 'gif', 'webp'], true) && !@getimagesize($file['tmp_name'])) throw new RuntimeException('That image could not be read.');
    $base = sanitize_slug(pathinfo($file['name'], PATHINFO_FILENAME)) ?: 'file';
    $dirRel = cfg('uploads') . '/' . date('Y/m');
    $dir = cfg('root') . '/' . $dirRel;
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) throw new RuntimeException('Cannot create ' . $dirRel);
    $name = "$base.$ext";
    for ($i = 2; is_file("$dir/$name"); $i++) $name = "$base-$i.$ext";
    if (!move_uploaded_file($file['tmp_name'], "$dir/$name")) throw new RuntimeException('Could not save the file.');
    @chmod("$dir/$name", 0644);
    log_activity("Uploaded $dirRel/$name");
    return ['rel' => "$dirRel/$name", 'url' => abs_url("$dirRel/$name"), 'name' => $name];
}

// ------------------------------------------------------------------ site health

function health_checks(): array
{
    $root = cfg('root');
    $idx = site_index();
    $noDesc = array_filter($idx, fn($p) => $p['desc'] === '' && !$p['noindex']);
    $longTitle = array_filter($idx, fn($p) => mb_strlen($p['title']) > 65);
    $robots = is_file("$root/robots.txt") ? (string)file_get_contents("$root/robots.txt") : '';
    $c = [];
    $add = function (bool $ok, string $label, string $fix, string $sev = 'recommended') use (&$c) {
        $c[] = ['ok' => $ok, 'label' => $label, 'fix' => $fix, 'sev' => $ok ? 'good' : $sev];
    };
    $add(is_writable($root . '/' . cfg('blog_index')) && is_writable($root), 'Pages can be saved from the dashboard', 'The web server user cannot write the site files. Ask your developer to give the PHP user write access to the site folder.', 'critical');
    $add(is_dir($root . '/' . cfg('uploads')) && is_writable($root . '/' . cfg('uploads')), 'Media uploads are writable', 'The uploads folder is not writable, so new media cannot be added.', 'critical');
    $add(is_writable(cfg('scheduler') . '/manifest.json'), 'Scheduled publishing is available', 'The blog scheduler queue is not writable, so posts cannot be scheduled for later (publishing now still works).');
    $add(is_file($root . '/' . cfg('sitemap')), 'An XML sitemap exists', 'No sitemap.xml was found.', 'critical');
    $add(stripos($robots, 'sitemap:') !== false, 'robots.txt points search engines at the sitemap', 'Add a "Sitemap:" line to robots.txt.');
    $add(str_starts_with(cfg('site_url'), 'https://'), 'Your site uses HTTPS', 'The site address is not HTTPS.', 'critical');
    $add(!$noDesc, count($noDesc) ? count($noDesc) . ' pages have no meta description' : 'Every indexable page has a meta description', 'Add descriptions in the SEO box of each page (see SEO Overview).');
    $add(!$longTitle, count($longTitle) ? count($longTitle) . ' page titles are longer than 65 characters' : 'Page titles fit in search results', 'Shorten them so Google does not cut them off.');
    $add(version_compare(PHP_VERSION, '8.1', '>='), 'PHP ' . PHP_VERSION . ' is supported', 'Upgrade PHP.', 'critical');
    $add(count(array_filter(users(), fn($u) => $u['role'] === 'administrator')) >= 1, 'An administrator account exists', 'Create an administrator.', 'critical');
    return $c;
}

function health_issues(): array
{
    return array_values(array_filter(health_checks(), fn($c) => !$c['ok']));
}
