<?php
$title = 'Valve Castings, Bodies & Bonnets | Unicorn Technoflex';
$description = 'Explore custom cast valve bodies, covers and bonnets. Define seat locations, machined interfaces and inspection requirements for a quotation.';
$canonicalPath = 'products/valve-casting-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Valve Casting Parts';
$applicationTitle = 'Cast bodies and covers for valves';
$applicationText = 'A valve body contains the flow passage and locates the internal components. A cover or bonnet closes the body and may guide the stem. Identify the item you need and its mating parts.';
$supplyDetails = 'Show the seat position relative to the bore, the end connections and the body-to-cover joint. Separate casting dimensions from finished dimensions and identify the surfaces included in your inspection plan.';
$orderTitle = 'Defining the supply boundary';
$orderText = 'A body, bonnet and cover may have separate drawings even when purchased together. List each item, its revision and quantity. Identify sealing surfaces that require protection during handling and transport.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Valve Casting Parts</div><span class="eyebrow">Product specifications</span><h1>Valve Casting Parts</h1><p>For valve bodies and covers, show the flow path, seat interfaces and mating faces. Specify which features need to be supplied as cast and which require machining.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Sectional drawing and connection dimensions</li><li>Service medium and specified material</li><li>Seat, flange and thread requirements</li><li>Testing, traceability and quantities</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
