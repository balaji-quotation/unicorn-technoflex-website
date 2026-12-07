<?php
$title = 'Custom Metal Fabrication & Welded Parts | Unicorn Technoflex';
$description = 'Request a quote for fabricated metal parts and welded assemblies. Specify cut profiles, bends, joints, finishing and machining after welding.';
$canonicalPath = 'products/fabricated-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Fabricated Parts';
$applicationTitle = 'Cut, formed and joined assemblies';
$applicationText = 'A fabricated part combines sections, plate or sheet into an assembly. For a bracket or frame, the mounting points and the relationship between them often determine whether the finished part will fit.';
$supplyDetails = 'Identify the material for each item and show the bends, joints and weld details. Mark faces or holes to be machined after joining and any areas that must remain free of coating.';
$orderTitle = 'Reviewing the assembly before finishing';
$orderText = 'Provide a parts list with thicknesses and quantities alongside the assembly drawing. Highlight holes that align across multiple plates and surfaces that need checking after welding. A marked view can also identify coating masks.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Fabricated Parts</div><span class="eyebrow">Product specifications</span><h1>Fabricated Parts</h1><p>For a fabricated component, include an assembly drawing and individual detail drawings. Identify the locating surfaces that must align after joining.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Bill of materials and section sizes</li><li>Joint details and welding requirements</li><li>Assembly tolerances and finish</li><li>Inspection and packaging instructions</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
