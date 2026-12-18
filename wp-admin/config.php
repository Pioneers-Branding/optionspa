<?php
// Site settings for this install. Everything else in wp-admin/ is site-agnostic.
$root = dirname(__DIR__);
return [
    'site_name'     => 'Options Psychiatry',
    'site_url'      => 'https://www.optionspa.com',
    'root'          => $root,
    // Users, revisions, drafts, trash and logs live outside the web root (and outside git).
    'data'          => dirname($root) . '/wp-admin-data',
    // The hourly blog scheduler's queue (scripts/sites/blog-scheduler/publish.py).
    'scheduler'     => dirname($root) . '/blog-scheduled',
    'timezone'      => 'America/New_York',
    'logo'          => 'lp/tms/logo.png',
    // A published post whose file and blog card are cloned for every new post.
    'post_template' => 'holiday-blues-vs-depression',
    'body_open'     => '<section class="tcb-post-content',
    'blog_index'    => 'blog.php',
    'blog_marker'   => '<!-- BLOG-SCHEDULER:CARDS -->',
    'sitemap'       => 'sitemap.xml',
    'menu_files'    => ['includes/header.php' => 'Header menu', 'includes/footer.php' => 'Footer'],
    'uploads'       => 'wp-content/uploads',
    // Not pages: never listed or edited.
    'skip'          => ['404.php', 'generated-homepage.php'],
];
