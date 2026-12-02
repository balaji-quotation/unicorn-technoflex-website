<section class="section section-paper">
  <div class="container split-section">
    <div class="section-heading"><h2><?= htmlspecialchars($applicationTitle) ?></h2></div>
    <div class="reading-copy">
      <p><?= htmlspecialchars($applicationText) ?></p>
      <p><?= htmlspecialchars($supplyDetails) ?></p>
    </div>
  </div>
</section>
<section class="section grid-paper" aria-labelledby="product-gallery-heading">
  <div class="container">
    <div class="section-heading"><h2 id="product-gallery-heading">Product gallery</h2></div>
    <div class="product-photo-gallery">
      <?php for ($slot = 1; $slot <= 12; $slot++):
          $stem = 'assets/img/products/' . basename($canonicalPath, '.php') . '-' . sprintf('%02d', $slot);
          $photo = '';
          foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
              $candidate = $stem . '.' . $extension;
              if (is_file(dirname(__DIR__) . '/' . $candidate)) {
                  $photo = $base . $candidate;
                  break;
              }
          }
      ?>
        <?php if ($photo !== ''): ?>
          <a class="product-photo-slot" href="<?= htmlspecialchars($photo) ?>">
            <img src="<?= htmlspecialchars($photo) ?>" loading="lazy" width="640" height="480" alt="<?= htmlspecialchars($productName) ?>, view <?= $slot ?>">
          </a>
        <?php else: ?>
          <div class="product-photo-slot is-empty" aria-hidden="true"></div>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
    <dialog class="product-preview" aria-label="Product photo preview">
      <form method="dialog"><button aria-label="Close photo preview" autofocus>Close ×</button></form>
      <img alt="">
    </dialog>
  </div>
</section>
