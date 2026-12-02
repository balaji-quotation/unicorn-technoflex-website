<?php
$stem = 'assets/img/products/' . basename($canonicalPath, '.php');
$titlePhoto = '';
foreach (['-hero', '', '-01'] as $suffix) {
    foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
        $candidate = $stem . $suffix . '.' . $extension;
        if (is_file(dirname(__DIR__) . '/' . $candidate)) {
            $titlePhoto = $base . $candidate;
            break 2;
        }
    }
}
?>
<div class="casting-frame"<?= $titlePhoto === '' ? ' aria-hidden="true"' : '' ?>>
  <?php if ($titlePhoto !== ''): ?>
    <img src="<?= htmlspecialchars($titlePhoto, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($productName, ENT_QUOTES) ?>">
  <?php endif; ?>
</div>
