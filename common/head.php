<?php
$siteUrl = 'https://unicorntechnoflex.com';
$host = strtolower(trim($_SERVER['SERVER_NAME'] ?? '', '[]'));
$isLocal = in_array($host, ['localhost', '127.0.0.1', '::1'], true);
$pixelId = getenv($isLocal ? 'UNICORN_META_TEST_PIXEL_ID' : 'UNICORN_META_PIXEL_ID') ?: '';
$pixelEnabled = preg_match('/^[0-9]{10,20}$/D', $pixelId)
    && ($isLocal || in_array($host, ['unicorntechnoflex.com', 'www.unicorntechnoflex.com'], true));
$localPixelPreview = $isLocal && !$pixelEnabled;
$pageUrl = $siteUrl . '/' . $canonicalPath;
?>
<head>
    <link rel="canonical" href="<?= htmlspecialchars($pageUrl, ENT_QUOTES) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Unicorn Technoflex">
    <meta property="og:title" content="<?= htmlspecialchars($title, ENT_QUOTES) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description, ENT_QUOTES) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($pageUrl, ENT_QUOTES) ?>">
    <meta property="og:image" content="<?= $siteUrl ?>/assets/img/unicornlogo.png">
    <meta property="og:image:alt" content="Unicorn Technoflex company logo">
    <meta name="twitter:title" content="<?= htmlspecialchars($title, ENT_QUOTES) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($description, ENT_QUOTES) ?>">
    <meta name="twitter:image" content="<?= $siteUrl ?>/assets/img/unicornlogo.png">
    <meta name="twitter:card" content="summary">
    <?php if ($canonicalPath === ''): ?>
    <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'Unicorn Technoflex','url'=>$siteUrl,'logo'=>$siteUrl.'/assets/img/unicornlogo.png','sameAs'=>['https://www.facebook.com/unicorntechnoflex','https://www.linkedin.com/in/unicorntechnoflex/']], JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#ff5a1f">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="<?= $base ?>assets/img/favicon-01.png" type="image/png" sizes="36x36">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css?v=contact-layout-1">
    <link rel="stylesheet" href="<?= $base ?>assets/css/visitor-settings.css?v=2">
    <script src="<?= $base ?>assets/js/visitor-settings.js?v=4" <?= $pixelEnabled ? 'data-pixel="' . $pixelId . '"' : '' ?> defer></script>
    <script src="<?= $base ?>assets/js/main.js?v=nav-1" defer></script>
  </head>
