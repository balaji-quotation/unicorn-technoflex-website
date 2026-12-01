<?php
$title = 'Drawing Submission Guide | Unicorn Technoflex';
$description = 'Send the drawing that controls acceptance of the finished part.';
$canonicalPath = 'resources/drawing-submission-guide.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Drawing Submission Guide</div><span class="eyebrow">Buyer resources</span><h1>Drawing Submission Guide</h1><p>Send the drawing that controls acceptance of the finished part. A 3D model can help explain the geometry, while the drawing identifies tolerances, material and finish.</p></div></section><section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Part number, drawing revision and measurement units</li><li>Dimensioned drawing and 3D model if available</li><li>Material grade, finish and critical characteristics</li><li>Quantities, destination and any NDA requirement</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
