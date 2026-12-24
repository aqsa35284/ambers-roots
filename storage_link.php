<?php
/**
 * 1-Click Storage Link Generator for WebSouls / cPanel
 * Visit: https://yourdomain.com/storage_link.php once after deployment
 */

$target = __DIR__ . '/storage/app/public';
$shortcut = __DIR__ . '/public/storage';

if (file_exists($shortcut)) {
    echo "Storage link already exists!";
    exit;
}

if (@symlink($target, $shortcut)) {
    echo "Success: Storage link created successfully!";
} else {
    // Fallback: If symlinks are disabled by hosting provider, copy directory structure
    echo "Notice: Symlink function may be disabled by your host. You can also run 'php artisan storage:link' via cPanel Terminal.";
}
