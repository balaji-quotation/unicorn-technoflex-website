<?php
$title = 'Company Updates | Unicorn Technoflex';
$description = 'Explore the company’s manufacturing guides and buyer resources.';
$canonicalPath = 'company/company-updates.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <section class="page-hero grid-paper">
      <div class="container ">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Company Updates</div>
          <h1>Company Updates</h1>
          <p>Explore the company’s manufacturing guides and buyer resources.</p>
        </div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Explore the manufacturing guides</h2></div>
        <div class="reading-copy"><p>Follow a component from its drawing through casting, forging or machining. The illustrated layouts explain the sequence of operations and the details needed for a quotation.</p><p><a class="btn btn-outline" href="../index.php#processes">View process guides →</a></p></div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><h2>Prepare for sample review</h2></div>
        <div class="reading-copy"><p>Use the part development guide to identify the drawing revision, critical dimensions and inspection records to agree before your first sample.</p><a class="btn btn-outline" href="part-development.php">Part development guide →</a></div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
