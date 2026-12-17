<?php
$siteUrl = 'https://unicorntechnoflex.com';
$host = strtolower(trim($_SERVER['SERVER_NAME'] ?? '', '[]'));
$isLocal = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
$pixelId = getenv($isLocal ? 'UNICORN_META_TEST_PIXEL_ID' : 'UNICORN_META_PIXEL_ID') ?: '';
$pixelEnabled = preg_match('/^[0-9]{10,20}$/D', $pixelId)
    && ($isLocal || in_array($host, ['unicorntechnoflex.com', 'www.unicorntechnoflex.com'], true));
$localPixelPreview = $isLocal && !$pixelEnabled;
$pageUrl = $siteUrl . '/' . $canonicalPath;
$previewImage = 'assets/img/unicornlogo.png';
$previewAlt = 'Unicorn Technoflex company logo';
if (str_starts_with($canonicalPath, 'products/category.php?type=')) {
    $previewImage = 'assets/img/categories/' . $categorySlug . '.webp';
    $previewAlt = $details['alt'];
} elseif (str_starts_with($canonicalPath, 'products/')) {
    require_once __DIR__ . '/catalogue-photo.php';
    $photoPath = productTitlePhoto(basename($canonicalPath, '.php'));
    if ($photoPath) {
        $previewImage = $photoPath;
        $previewAlt = $productName;
    }
}
?>
<head>
    <meta charset="utf-8">
    <?php if ($canonicalPath === 'login.php'): ?>
    <meta name="robots" content="noindex, follow">
    <?php endif; ?>
    <meta property="og:locale" content="en_IN">
    <link rel="canonical" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Unicorn Technoflex">
    <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description, ENT_QUOTES) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($pageUrl, ENT_QUOTES) ?>">
    <meta property="og:image" content="<?= $siteUrl ?>/<?= htmlspecialchars($previewImage, ENT_QUOTES) ?>">
    <meta property="og:image:alt" content="<?= htmlspecialchars($previewAlt, ENT_QUOTES) ?>">
    <meta name="twitter:title" content="<?= htmlspecialchars($title, ENT_QUOTES) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($description, ENT_QUOTES) ?>">
    <meta name="twitter:image" content="<?= $siteUrl ?>/<?= htmlspecialchars($previewImage, ENT_QUOTES) ?>">
    <meta name="twitter:card" content="<?= $previewImage === 'assets/img/unicornlogo.png' ? 'summary' : 'summary_large_image' ?>">
    <?php require __DIR__ . '/structured-data.php'; ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#fa8f2f">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="<?= $base ?>assets/img/favicon-01.png" type="image/png" sizes="36x36">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=sitemap-1">
    <link rel="stylesheet" href="<?= $base ?>assets/css/visitor-settings.css?v=2">
    <script src="<?= $base ?>assets/js/visitor-settings.js?v=4" <?= $pixelEnabled ? 'data-pixel="' . $pixelId . '"' : '' ?> defer></script>
    <script src="<?= $base ?>assets/js/main.js?v=search-1" defer></script>
  </head>
