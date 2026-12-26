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
    $previewAlt = $details['alt'] ?? $title;
} elseif (str_starts_with($canonicalPath, 'products/')) {
    require_once __DIR__ . '/catalogue-photo.php';
    $photoPath = productTitlePhoto(basename($canonicalPath, '.php'));
    if ($photoPath) {
        $previewImage = $photoPath;
        $previewAlt = $productName ?? $title;
    }
}
$previewCandidates = [];
if (isset($socialImage) && is_string($socialImage)) {
    $previewCandidates[] = $socialImage;
}
if (str_starts_with($canonicalPath, 'products/') && !str_contains($canonicalPath, '?')) {
    $previewCandidates[] = 'assets/img/products/unicorn-technoflex-' . basename($canonicalPath, '.php') . '.webp';
}
$processStems = [
    'processes/investment-casting.php' => 'investment',
    'processes/no-bake-casting.php' => 'no-bake',
    'processes/sand-casting.php' => 'sand-casting',
    'processes/shell-moulding.php' => 'shell-moulding',
    'processes/forging.php' => 'forging',
    'processes/machining.php' => 'machining',
];
if (isset($processStems[$canonicalPath])) {
    foreach (['jpg', 'webp', 'png', 'jpeg'] as $ext) {
        $previewCandidates[] = 'assets/img/processes/' . $processStems[$canonicalPath] . '-hero.' . $ext;
    }
}
$pageImages = [
    'index.php' => 'assets/img/quality-inspection.jpg',
    'company/about.php' => 'assets/img/processes/cnc-machining.webp',
    'company/corporate-responsibility.php' => 'assets/img/unicorn-technoflex-investment-casting-foundry-engineering-team.webp',
    'resources/case-studies.php' => 'assets/img/unicorn-technoflex-custom-metal-component-manufacturing-case-studies.webp',
    'quality/factory-audits.php' => 'assets/img/unicorn-technoflex-factory-audit-supplier-verification.webp',
    'request-quote.php' => 'assets/img/processes/cnc-machining.webp',
];
if (isset($pageImages[$canonicalPath])) {
    $previewCandidates[] = $pageImages[$canonicalPath];
}
foreach ($previewCandidates as $candidate) {
    if (preg_match('~^assets/img/[a-zA-Z0-9_./-]+\.(webp|jpg|jpeg|png)$~iD', $candidate)
        && !str_contains($candidate, '..') && is_file(dirname(__DIR__) . '/' . $candidate)) {
        $previewImage = $candidate;
        $previewAlt = $title;
        break;
    }
}
if (!is_file(dirname(__DIR__) . '/' . $previewImage)) {
    $previewImage = 'assets/img/unicornlogo.png';
    $previewAlt = 'Unicorn Technoflex company logo';
}
$previewSize = @getimagesize(dirname(__DIR__) . '/' . $previewImage);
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
    <?php if ($previewSize !== false): ?>
    <meta property="og:image:width" content="<?= (int) $previewSize[0] ?>">
    <meta property="og:image:height" content="<?= (int) $previewSize[1] ?>">
    <meta property="og:image:type" content="<?= htmlspecialchars($previewSize['mime'], ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <meta name="twitter:image:alt" content="<?= htmlspecialchars($previewAlt, ENT_QUOTES, 'UTF-8') ?>">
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
    <link rel="preload" href="<?= $base ?>assets/fonts/big-shoulders-display.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= $base ?>assets/fonts/hanken-grotesk.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=sitemap-1">
    <link rel="stylesheet" href="<?= $base ?>assets/css/visitor-settings.css?v=2">
    <script src="<?= $base ?>assets/js/enquiry-language.js?v=1" data-translation-enabled="<?= is_readable(dirname(__DIR__, 2) . '/unicorn-translation.key') ? '1' : '0' ?>" defer></script>
    <script src="<?= $base ?>assets/js/visitor-settings.js?v=5" <?= $pixelEnabled ? 'data-pixel="' . $pixelId . '"' : '' ?> defer></script>
    <script src="<?= $base ?>assets/js/main.js?v=enquiry-language-1" defer></script>
  </head>
