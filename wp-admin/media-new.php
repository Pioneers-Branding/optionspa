<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('media');
admin_header('Upload New Media');
?>
<div class="wrap">
<h1>Upload New Media</h1>
<div class="uploader-inline big" data-dropzone><h2>Drop files to upload</h2><p>or</p><p><label class="button button-hero">Select Files<input type="file" multiple hidden data-upload-input accept=".jpg,.jpeg,.png,.gif,.webp,.avif,.pdf,.mp4,.webm"></label></p><p class="max-upload-size">Maximum upload file size: 20 MB.</p></div>
<div class="upload-progress" data-upload-progress></div>
<p><a href="upload.php">Go to the Media Library</a></p>
</div>
<?php
admin_footer();
