<?php
// Add New Post is the post editor with nothing loaded.
unset($_GET["post"], $_GET["draft"], $_GET["scheduled"]);
require __DIR__ . "/post.php";
