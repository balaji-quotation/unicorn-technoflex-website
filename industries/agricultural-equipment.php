<?php
$title = 'Agricultural Equipment | Unicorn Technoflex';
$description = 'For agricultural machinery parts, tell us how the component mounts and where it experiences wear.';
$canonicalPath = 'industries/agricultural-equipment.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="../index.php#industries">Industries</a></div>
          <h1>Agricultural Equipment</h1>
          <p>A pivot that runs freely in the workshop can bind once soil reaches the joint. Tell us where the component sits on the implement, how it moves and which surfaces see the most wear.</p>
          <a class="btn btn-orange" href="../request-quote.php">Discuss your component ↗</a>
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="CNC milling equipment for finishing mounting faces and bores"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container">
        <div class="section-heading"><h2>What matters in the field</h2></div>
        <div class="industry-topics">
          <article><h3>Mounting and movement</h3><p>For a linkage bracket, show the pin diameter, the distance between the lugs and the faces that locate the bracket on the frame. These dimensions define how the assembly fits.</p></article>
          <article><h3>Wear and exposure</h3><p>Identify the surfaces that contact soil, crop residue or moisture. Mark any area that needs hardening or coating, and any bore or thread that must stay clear of coating.</p></article>
          <article><h3>Seasonal supply</h3><p>Separate the quantity needed for field trials from the production order. Include your assembly date so tooling, samples and finishing can be reviewed against the season.</p></article>
        </div>
      </div>
    </section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><span class="eyebrow">Drawing review</span><h2>Field conditions shape the part</h2><p>For example, a replacement pivot bush enquiry should identify the mating pin, housing bore, installed length and lubrication arrangement.</p>
        <a class="btn btn-outline" href="../processes/machining.php">Explore Machining →</a>
      </div>
      <div class="check-panel"><h3>What to send for a quote</h3><ul class="check-list"><li>Mounting points and mating components</li><li>Surfaces exposed to soil, moisture or abrasion</li><li>Material and wear requirements</li><li>Seasonal quantities and delivery window</li></ul>
        <a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
