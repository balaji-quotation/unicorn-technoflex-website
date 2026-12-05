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

<section class="section section-paper" aria-labelledby="agriculture-applications-title">
  <div class="container">
    <div class="section-heading"><h2 id="agriculture-applications-title">Agricultural <em>applications</em></h2></div>
    <div class="ag-application-cards">
      <article>
        <h3>Gearbox housings</h3>
        <p>In tractors and rotary tillers, the housing holds the shaft bearings in alignment. Mark the bearing bores and cover face on your drawing for machining review.</p>
        <a href="machined-parts.php">Explore machined parts <span aria-hidden="true">↗</span></a>
      </article>
      <article>
        <h3>Hubs and pivot bushes</h3>
        <p>Wheel hubs carry the implement wheel. Pivot bushes let linkage joints move around a pin. Include the mating shaft or pin size and the housing bore with your enquiry.</p>
        <a href="forged-rings-bushes-washers.php">Explore rings and bushes <span aria-hidden="true">↗</span></a>
      </article>
      <article>
        <h3>Irrigation pump bodies</h3>
        <p>The casing directs water from the impeller to the outlet. Show the cover joint, sealing faces and pipe connections so we can review how the body fits your pump.</p>
        <a href="pump-casting-parts.php">Explore pump castings <span aria-hidden="true">↗</span></a>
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
