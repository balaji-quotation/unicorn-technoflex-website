<?php
$title = 'Custom Boiler Parts & Supports | Unicorn Technoflex';
$description = 'Request a drawing review for boiler brackets, covers and supports. Share service conditions, material grade and inspection requirements for your component.';
$canonicalPath = 'products/boiler-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Boiler Parts';
$applicationTitle = 'Components for boiler assemblies';
$applicationText = 'A mounting bracket and a pressure-retaining component have different supply requirements. Identify the part on an assembly drawing and describe the temperature, medium and conditions it will encounter.';
$supplyDetails = 'For a replacement, include the drawing revision and mating features. For a pressure-boundary part, supply the governing specification, material traceability and inspection requirements for feasibility review before quotation.';
$orderTitle = 'Ordering a replacement';
$orderText = 'Use the assembly item number to distinguish similar brackets, covers or supports. For paired or handed parts, identify left and right separately. State whether the order covers the loose component or an item with welded attachments.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Boiler Parts</div><span class="eyebrow">Product specifications</span><h1>Boiler Parts</h1><p>Identify where the part fits in the boiler assembly and whether it forms part of the pressure boundary. Share the service conditions and documentation your order requires.</p></div>
        <?php require $common . 'product-title-photo.php'; ?>
      </div>
    </section>
    <?php require $common . 'product-gallery.php'; ?>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Assembly reference and drawing revision</li><li>Design temperature and pressure where applicable</li><li>Material and traceability requirements</li><li>Inspection, certification and delivery requirements</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
