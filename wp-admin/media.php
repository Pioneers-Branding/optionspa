<?php
// JSON endpoints for the media library and the media picker.
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('media');
$act = (string)($_GET['action'] ?? 'list');
if ($act === 'list') {
    $q = strtolower(trim((string)($_GET['s'] ?? '')));
    $type = (string)($_GET['type'] ?? '');
    $items = array_values(array_filter(media_items(), fn($m) => ($q === '' || str_contains(strtolower($m['rel']), $q)) && ($type === '' || $m['type'] === $type)));
    $page = max(1, (int)($_GET['paged'] ?? 1));
    json_out(['total' => count($items), 'items' => array_slice($items, ($page - 1) * 80, 80)]);
}
if ($act === 'details') {
    $rel = (string)($_GET['rel'] ?? '');
    if (!valid_media_rel($rel)) json_out(['error' => 'Not found'], 404);
    $p = cfg('root') . '/' . $rel;
    $dim = @getimagesize($p);
    json_out(['rel' => $rel, 'url' => abs_url($rel), 'size' => filesize($p), 'mtime' => filemtime($p), 'width' => $dim[0] ?? null, 'height' => $dim[1] ?? null, 'used' => media_usage($rel)]);
}
if (!is_post()) json_out(['error' => 'POST required'], 405);
check_csrf();
try {
    if ($act === 'upload') {
        $out = [];
        $files = $_FILES['async-upload'] ?? $_FILES['file'] ?? null;
        if (!$files) throw new RuntimeException('No file received. The file may be larger than the server allows.');
        if (is_array($files['name'])) {
            foreach ($files['name'] as $i => $n) $out[] = handle_upload(['name' => $n, 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]]);
        } else {
            $out[] = handle_upload($files);
        }
        json_out(['ok' => true, 'files' => $out]);
    }
    if ($act === 'delete') {
        require_cap('delete');
        $rel = (string)($_POST['rel'] ?? '');
        if (!valid_media_rel($rel)) throw new RuntimeException('File not found.');
        $used = media_usage($rel);
        if ($used && empty($_POST['force'])) json_out(['error' => 'in_use', 'used' => $used], 409);
        $trash = data_path('media-trash/' . date('Ymd-His') . '-' . basename($rel));
        rename(cfg('root') . '/' . $rel, $trash);
        log_activity("Deleted media $rel (kept in media-trash)");
        json_out(['ok' => true]);
    }
} catch (Throwable $e) {
    json_out(['error' => $e->getMessage()], 422);
}
json_out(['error' => 'Unknown action'], 400);
