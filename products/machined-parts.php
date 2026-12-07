<?php
$title = 'Precision CNC Machined Parts to Drawing | Unicorn Technoflex';
$description = 'Request CNC, VMC or HMC machining for custom components. Specify the blank, bore tolerances, datum faces, surface finish and production quantities.';
$canonicalPath = 'products/machined-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Machined Parts';
$applicationTitle = 'Precision features on blanks and bar stock';
$applicationText = 'Machining produces the surfaces that locate, seal or move against another part. A shaft may need a turned bearing seat, while a housing may need a milled mounting face and a bored opening.';
$supplyDetails = 'Show how each critical feature is measured from its datum. Specify the starting material, threads, edge treatment and surface finish, along with the dimensions to be reported at inspection.';
$orderTitle = 'Quoting repeat batches';
$orderText = 'For a repeat order, share the latest revision and any agreed first-sample inspection record. Identify changes to material, mating parts or finish since the previous batch, and list the quantity needed per release.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Machined Parts</div><span class="eyebrow">Product specifications</span><h1>Machined Parts</h1><p>For a machined component, mark the surfaces that control fit and function. Include the starting stock or blank details if these are fixed by your design.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Part number and finished drawing</li><li>Material and starting blank</li><li>Critical diameters, threads and datum relationships</li><li>Surface finish, inspection and quantity</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
