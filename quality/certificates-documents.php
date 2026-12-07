<?php
$title = 'Quality Certificates & Inspection Reports | Unicorn Technoflex';
$description = 'Request material certificates, inspection reports and manufacturing records for your component. Confirm the documents needed before order release.';
$canonicalPath = 'quality/certificates-documents.php';
$base = '../';
$documents = [
    'quality-management' => 'Quality Management Certificate',
    'material-test' => 'Material Test Certificate',
    'dimensional-inspection' => 'Dimensional Inspection Report',
    'lot-traceability' => 'Lot Traceability Record',
];
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Certificates &amp; Documents</div><span class="eyebrow">Quality documents</span><h1>Certificates &amp; Documents</h1><p>Tell us which certificates or reports your purchasing team needs before order release. We review document availability for the specific part, manufacturing site and order.</p></div></section>
    <section class="section" aria-labelledby="document-previews">
      <div class="container">
        <div class="section-heading">
          <h2 id="document-previews">Document previews</h2>
        </div>
        <div class="document-cards">
          <?php foreach ($documents as $slug => $name):
              $preview = '';
              foreach (['jpg', 'webp', 'png', 'jpeg'] as $extension) {
                  $path = 'assets/img/documents/' . $slug . '.' . $extension;
                  if (is_file(dirname(__DIR__) . '/' . $path)) {
                      $preview = $base . $path;
                      break;
                  }
              }
          ?>
            <figure class="document-card">
              <div class="document-cover">
                <?php if ($preview !== ''): ?>
                  <img src="<?= htmlspecialchars($preview, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($name) ?> preview" loading="lazy">
                <?php else: ?>
                  <div class="document-sheet">
                    <span class="document-sample">Sample</span>
                    <strong aria-hidden="true"><?= htmlspecialchars($name) ?></strong>
                    <span class="document-lines" aria-hidden="true"></span>
                  </div>
                <?php endif; ?>
              </div>
              <figcaption><?= htmlspecialchars($name) ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>Documents to request</h2></div><div class="check-panel"><ul class="check-list"><li>Certificate type, issuing body and site scope required</li><li>Material certification and lot traceability</li><li>Dimensional or test report requirements</li><li>Document language and delivery stage</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
