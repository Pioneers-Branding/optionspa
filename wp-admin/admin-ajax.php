<?php
// The site's leftover Thrive/Elementor scripts post here on every page view and expect JSON; answer empty instead of 404.
header('Content-Type: application/json');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
echo '{}';
