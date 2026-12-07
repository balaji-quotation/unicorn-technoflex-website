<?php
$title = 'Hydrant Valve Bodies & Machined Components | Unicorn Technoflex';
$description = 'Discuss cast hydrant valve bodies, machined seats and outlet connections. Share your drawing, material specification and acceptance requirements.';
$canonicalPath = 'products/hydrant-valves.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Hydrant Valves';
$applicationTitle = 'Hydrant valve bodies and interfaces';
$applicationText = 'The valve body connects the water supply to the outlet. The seat and closure control flow, while the inlet and outlet must match the installation. Identify the exact component or assembly covered by your enquiry.';
$supplyDetails = 'Mark the seat, stem alignment and connection faces that require machining after casting. For an assembly enquiry, include the test procedure, acceptance criteria and any approval required for the intended installation.';
$orderTitle = 'Body casting or valve assembly?';
$orderText = 'For a body only, indicate the surfaces your team will machine. For an assembled valve, list the spindle, seat, outlet fitting and operating hardware covered by the order. A marked assembly view helps separate supplied items from mating equipment.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Hydrant Valves</div><span class="eyebrow">Product specifications</span><h1>Hydrant Valves</h1><p>For hydrant valve components, specify whether you need a body, a machined part or an assembly. Include the mating interfaces and acceptance criteria in the enquiry.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Inlet and outlet connection drawings</li><li>Seat dimensions and machined faces</li><li>Material grade and specified pressure test</li><li>Applicable approvals, quantities and delivery location</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
