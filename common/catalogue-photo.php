<?php
function cataloguePhoto(string $slug): string
{
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
        $relative = 'assets/img/products/' . $slug . '.' . $extension;
        if (is_file(dirname(__DIR__) . '/' . $relative)) {
            return $relative;
        }
    }
    return 'assets/img/products/placeholder.svg';
}
