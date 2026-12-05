<section class="page-hero grid-paper">
  <div class="container casting-intro">
    <div class="page-hero-copy">
      <div class="breadcrumb"><a href="../index.php#products">Product catalogue</a> / Agriculture</div>
      <h1>Agricultural machinery components</h1>
      <p>Unicorn Technoflex develops cast, forged and machined parts to your drawing in Gondal, Gujarat. For a tractor housing, implement hub or irrigation pump body, we can review supply as a rough blank or as a finished component ready for your assembly checks.</p>
      <a class="btn btn-orange" href="../request-quote.php#quoteForm">Send your drawing ↗</a>
    </div>
    <figure style="margin:0">
      <div class="casting-frame" style="aspect-ratio:3/2"><img src="../assets/img/categories/agriculture.webp" width="960" height="640" alt="Illustration of gearbox housings, a bearing support, a pump body and a wheel hub"></div>
      <figcaption>Illustrative agricultural components · Sample image</figcaption>
    </figure>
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

<section class="section grid-paper">
  <div class="container">
    <div class="section-heading"><h2>Where the parts <em>fit.</em></h2></div>
    <div class="industry-topics">
      <article><h3>Tractor and tiller housings</h3>
        <p>A gearbox housing locates the shaft bearings and mates with a cover. Mark the bearing bores, cover face and dowel locations so we can review which features need machining together.</p>
        <a href="machined-parts.php">Machined parts ↗</a>
      </article>
      <article><h3>Implement hubs and pivot bushes</h3>
        <p>On a wheel hub or linkage bush, the shaft and housing determine the fit. Share both mating sizes and the installed length. For a replacement, identify worn surfaces before they are used as dimensional references.</p>
        <a href="forged-rings-bushes-washers.php">Rings, bushes and washers ↗</a>
      </article>
      <article><h3>Irrigation pump bodies</h3>
        <p>A pump casing must match its cover and pipe connections. Mark the locating step, sealing faces and connection orientation. Specify any machining your own workshop will complete.</p>
        <a href="pump-casting-parts.php">Pump casting parts ↗</a>
      </article>
    </div>
  </div>
</section>

<section class="section grid-paper" id="product-gallery" aria-labelledby="agriculture-gallery-title">
  <div class="container">
    <div class="section-heading"><h2 id="agriculture-gallery-title">Agriculture <em>product gallery.</em></h2></div>
    <div class="product-photo-gallery agriculture-gallery">
      <?php
      $galleryParts = [
          'Tractor transmission housing', 'Implement wheel hub', 'Disc harrow bearing housing', 'Rotary tiller gearbox housing',
          'Irrigation pump casing', 'Pump cover', 'Pivot bush', 'Spacer ring',
          'Linkage bracket', 'Bearing cap', 'Drive flange', 'Gearbox end cover',
      ];
      foreach ($galleryParts as $index => $part):
          $number = sprintf('%02d', $index + 1);
          $folder = 'assets/img/categories/agriculture-gallery/';
          $file = $folder . 'sample-' . $number . '.webp';
          $caption = $part . ' · Sample image';
          foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
              $candidate = $folder . $number . '.' . $extension;
              if (is_file(dirname(__DIR__) . '/' . $candidate)) {
                  $file = $candidate;
                  $caption = $part;
                  break;
              }
          }
      ?>
        <a class="product-photo-slot" href="<?= $base . $file ?>" aria-label="View <?= htmlspecialchars($caption) ?>">
          <img src="<?= $base . $file ?>" alt="<?= htmlspecialchars($caption) ?>" loading="lazy" width="384" height="341">
          <span class="agriculture-gallery-caption" aria-hidden="true">
            <small><?= $caption === $part ? 'Agriculture' : 'Sample image' ?></small>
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
      <p>For an implement hub, the wheel mounting face and bearing seat are useful starting points for a first-sample check. Your drawing defines the dimensions, tolerances and reference faces used for acceptance.</p>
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
      <p>Send the latest drawing, material grade, trial quantity and expected batch size. For a replacement, include a photo of the installed part, the equipment model and any dimensions you can verify. Tell us when the parts are needed for assembly or the next field season.</p>
      <a class="btn btn-orange" href="../request-quote.php#quoteForm">Request an agriculture quote ↗</a>
    </div>
  </div>
</section>
