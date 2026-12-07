<?php
$title = 'Pump Castings, Housings & Covers | Unicorn Technoflex';
$description = 'Review custom pump casing and cover requirements, from rough castings to finished bores and sealing faces. Send a drawing for a manufacturing quote.';
$canonicalPath = 'products/pump-casting-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Pump Casting Parts';
$applicationTitle = 'Cast housings and covers for pumps';
$applicationText = 'A pump casing directs fluid through the pump. Its cover, joint faces and locating bores must fit the adjoining components. Section views help explain the shape of passages hidden inside the casting.';
$supplyDetails = 'For a raw casting, show machining stock on faces and bores. For a finished housing, specify the reference faces, bore alignment, gasket areas and any leak-test acceptance criteria.';
$orderTitle = 'Housing and cover alignment';
$orderText = 'Show the joint between the housing and its cover, including locating steps or dowels. Identify surfaces machined together and whether the housing and cover must be supplied as a matched pair.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Pump Casting Parts</div><span class="eyebrow">Product specifications</span><h1>Pump Casting Parts</h1><p>For a pump housing or related casting, send views of the internal passages as well as the outside profile. Mark the faces and bores that locate the casting in the assembly.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Section views and mating part details</li><li>Fluid exposure and material grade</li><li>Critical bores, sealing faces and machining allowances</li><li>Leak test or inspection criteria</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
