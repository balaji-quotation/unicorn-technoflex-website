<?php
$title = 'Camlock Couplings & Adapters | Unicorn Technoflex';
$description = 'Explore cam and groove coupling bodies, adapters and mating connections. Send the size, material, seal and end connection details for a quote.';
$canonicalPath = 'products/camlock-couplings.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Camlock Couplings';
$applicationTitle = 'Quick connections for fluid-transfer lines';
$applicationText = 'A camlock coupling joins a hose or pipe to a matching adapter. The cam arms draw the two halves together against a gasket. Tell us which half you need and what it connects to at each end.';
$supplyDetails = 'For a coupling body, mark the groove, gasket pocket and hose or threaded end on the drawing. Include the alloy and seal specification so the body and seal can be reviewed for the intended service.';
$orderTitle = 'Ordering matching halves';
$orderText = 'Identify the adapter and coupler separately, including their end connections. If the order includes cam arms, pins, retaining rings or gaskets, list them against the body so the quotation covers the complete set.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Camlock Couplings</div><span class="eyebrow">Product specifications</span><h1>Camlock Couplings</h1><p>For a camlock coupling enquiry, identify both mating ends. The connection profile, seal interface and operating medium help define the component you need.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Coupling type and mating profile</li><li>End connection, dimensions and seal details</li><li>Material, service medium and operating conditions</li><li>Quantity and any required testing</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
