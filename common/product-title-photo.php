<?php
require_once __DIR__ . '/catalogue-photo.php';
$titlePhoto = productTitlePhoto(basename($canonicalPath, '.php'));
?>
<div class="casting-frame"<?= $titlePhoto === null ? ' aria-hidden="true"' : '' ?>>
  <?php if ($titlePhoto !== null): ?>
    <img src="<?= htmlspecialchars($base . $titlePhoto, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($productName, ENT_QUOTES) ?>">
  <?php endif; ?>
</div>
