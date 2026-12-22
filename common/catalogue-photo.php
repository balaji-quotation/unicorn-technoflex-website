<?php
function productTitlePhoto(string $slug): ?string
{
    if (!preg_match('/^[a-z0-9-]+$/D', $slug)) {
        return null;
    }
    foreach (['webp', 'jpg', 'png', 'jpeg'] as $extension) {
        $relative = 'assets/img/products/unicorn-technoflex-' . $slug . '.' . $extension;
        if (is_file(dirname(__DIR__) . '/' . $relative)) {
            return $relative;
        }
    }
    foreach (['-hero', '', '-01'] as $suffix) {
        foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
            $relative = 'assets/img/products/' . $slug . $suffix . '.' . $extension;
            if (is_file(dirname(__DIR__) . '/' . $relative)) {
                return $relative;
            }
        }
    }
    return null;
}

function cataloguePhoto(string $slug): string
{
    return productTitlePhoto($slug) ?? 'assets/img/products/placeholder.svg';
}
