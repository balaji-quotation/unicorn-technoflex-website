<section class="section section-paper">
  <div class="container split-section">
    <div class="section-heading"><h2><?= htmlspecialchars($applicationTitle) ?></h2></div>
    <div class="reading-copy">
      <p><?= htmlspecialchars($applicationText) ?></p>
      <p><?= htmlspecialchars($supplyDetails) ?></p>
      <h3><?= htmlspecialchars($orderTitle) ?></h3>
      <p><?= htmlspecialchars($orderText) ?></p>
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
          $demo = $photo === '';
          if ($demo) {
              $sample = $slot % 2 ? 'cnc-machining.webp' : 'wax-presses.webp';
              $photo = $base . 'assets/img/processes/' . $sample;
          }
          $label = $demo ? 'Sample workshop photo ' . $slot : $productName . ', view ' . $slot;
      ?>
          <a class="product-photo-slot" href="<?= htmlspecialchars($photo) ?>">
            <img src="<?= htmlspecialchars($photo) ?>" loading="lazy" width="640" height="480" alt="<?= htmlspecialchars($label) ?>">
            <?php if ($demo): ?><small style="position:absolute;bottom:6px;left:6px;background:#191713;color:white;padding:3px 7px">Sample photo</small><?php endif; ?>
          </a>
      <?php endfor; ?>
    </div>
    <dialog class="product-preview" aria-labelledby="preview-caption">
      <img alt="">
      <button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button>
      <form method="dialog" class="preview-caption">
        <span id="preview-caption"></span>
        <button class="preview-close" aria-label="Close photo preview" autofocus>×</button>
      </form>
    </dialog>
  </div>
</section>
