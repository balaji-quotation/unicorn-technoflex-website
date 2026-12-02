<?php
$title = 'Investment Casting | Unicorn Technoflex';
$description = 'Investment casting uses a wax pattern and a ceramic shell to form metal parts with detailed profiles.';
$canonicalPath = 'processes/investment-casting.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Investment Casting</div><span class="eyebrow">Manufacturing process</span><h1>Investment Casting</h1><p>Investment casting uses a wax pattern and a ceramic shell to form metal parts with detailed profiles. For example, a housing can be cast with a curved outer profile, then machined where a shaft must fit.</p><div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a><a class="btn btn-outline" href="#casting-steps">See the process ↓</a></div></div><figure class="casting-photo">
              <img src="../assets/img/processes/wax-presses.webp" width="773" height="411" alt="Row of wax presses used to make investment casting patterns" loading="lazy">
              <figcaption>Wax presses form the patterns used to build the ceramic mould.</figcaption>
            </figure></div></section>
    <section class="section" id="casting-steps">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Step by step</span><h2>From drawing to <em>finished casting.</em></h2></div>
          <p>Follow a typical part through the foundry. Your drawing determines which finishing operations and inspection checks are needed.</p>
        </div>
        <ol class="casting-sequence">
          <li><span class="casting-number" aria-hidden="true">01</span>
            <div><h3>Review your drawing</h3><p>We review the part shape, material and quantity. Mark the faces, holes and threads that must fit another component so we can plan any machining.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">02</span>
            <div><h3>Make a wax pattern</h3><p>A tool forms a wax copy of the part. Each wax copy will produce one metal casting.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">03</span>
            <div><h3>Join the wax patterns</h3><p>Several copies are attached to a central wax stem. This tree shape creates a path for metal to reach each part.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">04</span>
            <div><h3>Build a ceramic shell</h3><p>The wax tree is dipped in a ceramic mixture, coated with grains and dried. These layers build a rigid shell around the wax.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">05</span>
            <div><h3>Remove the wax</h3><p>Heat removes the wax. The empty shell retains the shape of the parts and is fired to prepare it for pouring.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">06</span>
            <div><h3>Pour and cool the metal</h3><p>Molten alloy flows through the central channel into each cavity. As it cools, the metal solidifies in the shape of the original pattern.</p></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">07</span>
            <div><h3>Separate and finish the parts</h3><p>The shell is broken away. Each part is cut from the tree and the cut area is ground smooth. Heat treatment, machining or surface finishing follows if specified.</p><figure class="casting-photo">
              <img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="Operator beside a row of CNC milling machines" loading="lazy">
              <figcaption>CNC milling is used when a cast face or feature needs machining to meet the drawing.</figcaption>
            </figure></div>
          </li>
          <li><span class="casting-number" aria-hidden="true">08</span>
            <div><h3>Inspect the finished casting</h3><p>The agreed dimensions and finish are checked against your drawing. Where sample approval is required, you review the sample and inspection results before production proceeds.</p></div>
          </li>
        </ol>
      </div>
    </section>
<section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Part drawing, revision and critical dimensions</li><li>Material grade and finished weight, if known</li><li>Surfaces to machine or finish after casting</li><li>Sample quantity, annual demand and inspection requirements</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
<nav class="container casting-related" aria-label="Other manufacturing processes">
      <strong>Explore our other processes</strong>
      <a href="sand-casting.php">Sand Casting →</a>
      <a href="forging.php">Forging →</a>
      <a href="machining.php">Machining →</a>
    </nav>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
