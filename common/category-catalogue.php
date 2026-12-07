<section class="page-hero grid-paper">
  <div class="container casting-intro">
    <div class="page-hero-copy">
      <div class="breadcrumb"><a href="../index.php#products">Product catalogue</a> / <?= htmlspecialchars($categoryName) ?></div>
      <h1><?= htmlspecialchars($catalogue['heading']) ?></h1>
      <p><?= htmlspecialchars($catalogue['intro']) ?></p>
      <a class="btn btn-orange" href="../request-quote.php#quoteForm">Send your drawing ↗</a>
    </div>
    <div class="casting-frame">
      <img src="../assets/img/categories/<?= $categorySlug ?>.webp" width="960" height="640" alt="<?= htmlspecialchars($details['alt']) ?>">
    </div>
  </div>
</section>

<section class="section section-paper">
  <div class="container">
    <div class="section-heading">
      <h2>In-house facilities <em>in Gondal.</em></h2>
      <p>Four casting and forging routes are supported by CNC, VMC and HMC machining and laboratory inspection. The figures below are facility capacities in metric tonnes per month. For your order, we review part weight, tooling and batch size before confirming a schedule.</p>
    </div>
    <?php require $common . 'capability-cards.php'; ?>
  </div>
</section>

<section class="section section-paper" aria-labelledby="<?= $categorySlug ?>-applications-title">
  <div class="container">
    <div class="section-heading"><h2 id="<?= $categorySlug ?>-applications-title"><?= $categorySlug === 'agriculture' ? 'Agricultural' : htmlspecialchars($categoryName) ?> <em>applications</em></h2></div>
    <div class="ag-application-cards">
      <?php foreach ($catalogue['applications'] as [$heading, $copy, $path, $link]): ?>
        <article>
          <h3><?= htmlspecialchars($heading) ?></h3>
          <p><?= htmlspecialchars($copy) ?></p>
          <a href="<?= htmlspecialchars($path) ?>"><?= htmlspecialchars($link) ?> <span aria-hidden="true">↗</span></a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section grid-paper" id="product-gallery" aria-labelledby="<?= $categorySlug ?>-gallery-title">
  <div class="container">
    <div class="section-heading"><h2 id="<?= $categorySlug ?>-gallery-title"><?= htmlspecialchars($categoryName) ?> <em>product gallery.</em></h2></div>
    <div class="product-photo-gallery agriculture-gallery">
      <?php
      $folder = 'assets/img/categories/' . $categorySlug . '-gallery/';
      foreach ($catalogue['parts'] as $index => $part):
          $number = sprintf('%02d', $index + 1);
          $file = $folder . 'sample-' . $number . '.webp';
          foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
              $candidate = $folder . $number . '.' . $extension;
              if (is_file(dirname(__DIR__) . '/' . $candidate)) {
                  $file = $candidate;
                  break;
              }
          }
      ?>
        <a id="part-<?= $index + 1 ?>" class="product-photo-slot" href="<?= $base . $file ?>" aria-label="View <?= htmlspecialchars($part) ?>">
          <img src="<?= $base . $file ?>" alt="<?= htmlspecialchars($part) ?>" loading="lazy" width="384" height="341">
          <span class="agriculture-gallery-caption" aria-hidden="true">
            <small><?= htmlspecialchars($categoryName) ?></small>
            <strong><?= htmlspecialchars($part) ?></strong>
          </span>
        </a>
      <?php endforeach; ?>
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

<section class="section section-paper">
  <div class="container split-section">
    <div class="split-copy">
      <h2>What you review before production</h2>
      <p><?= htmlspecialchars($catalogue['inspection']) ?></p>
      <a href="../quality/quality-inspection.php">Explore quality and inspection ↗</a>
    </div>
    <div class="check-panel">
      <h3>From drawing to batch release</h3>
      <ol>
        <li><strong>Drawing review.</strong> Confirm the revision, material, supply condition and critical fits. Identify any tooling or machining allowance needed.</li>
        <li><strong>First sample.</strong> Agree which features to measure and which dimensional or material records you need. Review the results against the drawing.</li>
        <li><strong>Production release.</strong> Record sample approval or agreed changes, then confirm the batch quantity, packing and delivery window.</li>
      </ol>
    </div>
  </div>
</section>

<section class="section grid-paper">
  <div class="container split-section">
    <div class="section-heading"><h2>Have a drawing or <em>a replacement part?</em></h2></div>
    <div class="reading-copy">
      <p><?= htmlspecialchars($details['enquiry']) ?></p>
      <a class="btn btn-orange" href="../request-quote.php#quoteForm">Request a quote ↗</a>
    </div>
  </div>
</section>
