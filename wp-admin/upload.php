<?php
require __DIR__ . '/lib/boot.php';
require_login();
require_cap('media');
admin_header('Media Library');
?>
<div class="wrap" data-media-library>
<h1 class="wp-heading-inline">Media Library</h1>
<a href="media-new.php" class="page-title-action">Add New Media File</a>
<hr class="wp-header-end">
<div class="media-toolbar wp-filter">
  <div class="media-toolbar-secondary">
    <select data-media-type><option value="">All media items</option><option value="image">Images</option><option value="document">Documents</option><option value="video">Video</option></select>
    <span class="media-count" data-media-count></span>
  </div>
  <div class="media-toolbar-primary search-form"><label for="media-search-input" class="screen-reader-text">Search media</label><input type="search" placeholder="Search media" id="media-search-input" data-media-search></div>
</div>
<div class="uploader-inline" data-dropzone><p>Drop files to upload, or <label class="button">Select Files<input type="file" multiple hidden data-upload-input accept=".jpg,.jpeg,.png,.gif,.webp,.avif,.pdf,.mp4,.webm"></label></p><p class="max-upload-size">Maximum upload file size: 20 MB. Images, PDF and MP4/WebM video.</p><div class="upload-progress" data-upload-progress></div></div>
<ul class="attachments" data-media-grid></ul>
<p class="load-more-wrapper"><button class="button" data-media-more hidden>Load more</button></p>
</div>
<div class="media-modal-details" data-media-details hidden></div>
<?php
admin_footer();
