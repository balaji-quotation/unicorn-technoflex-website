<?php
$title = 'Custom Forged Flanges & Machined Blanks | Unicorn Technoflex';
$description = 'Enquire about forged flange blanks or finished pipe flanges made to drawing. Specify bore, facing, bolt pattern, material and inspection records.';
$canonicalPath = 'products/forged-flanges.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Forged Flanges';
$applicationTitle = 'Bolted connections for pipes and equipment';
$applicationText = 'A forged flange locates a bolted joint and provides a face for sealing. A replacement flange needs to match the mating bore, bolt pattern and gasket contact surface.';
$supplyDetails = 'Specify a forged blank if your shop will finish the part. For a machined flange, identify the face profile and finish, hole layout, bore tolerance and any marking or material documentation required.';
$orderTitle = 'Matching an existing flange';
$orderText = 'Give the standard and designation where available. For a drawing-specific flange, show the bolt circle, hole count and orientation relative to any offset feature. Identify the gasket contact area and any protective packing needed for its finished face.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Forged Flanges</div><span class="eyebrow">Product specifications</span><h1>Forged Flanges</h1><p>A flange drawing should show how the part mates, seals and fastens. Identify the facing detail and whether you need a blank or a fully machined flange.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Flange drawing or applicable standard and designation</li><li>Bore, bolt circle and facing detail</li><li>Material grade and heat treatment</li><li>Inspection documents and order quantity</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
