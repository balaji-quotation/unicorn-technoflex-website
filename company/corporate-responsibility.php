<?php
$title = 'Corporate Responsibility | Unicorn Technoflex';
$description = 'How to agree site responsibilities, quality checks and supplier documentation for a custom component.';
$canonicalPath = 'company/corporate-responsibility.php';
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
      <div class="container casting-intro">
        <div class="page-hero-copy">
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Corporate Responsibility</div>
          <h1>Corporate Responsibility</h1>
          <p>Responsible manufacturing starts with a clear agreement about the part. A buyer should know where work will take place, which drawing governs the order and who will review the finished component.</p>
          
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/wax-presses.webp" alt="Wax pattern presses from the company profile"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Know the manufacturing route</h2></div>
        <div class="reading-copy"><p>A single order can involve a casting shop, a machine shop and an inspection site. During quotation, identify each operation and ask our team to confirm the site and the party responsible for final release.</p><a class="btn btn-outline" href="facilities-machinery.php">Review facilities →</a></div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><h2>Define acceptance before production</h2></div>
        <div class="reading-copy"><p>For a pump housing, the sealing face and bore may matter more to assembly than the outer casting surface. Mark those features on the drawing and specify the checks you want on the sample and production lot.</p><a class="btn btn-outline" href="../quality/quality-inspection.php">Plan inspection →</a></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Review site-specific requirements</h2></div>
        <div class="reading-copy"><p>Share your supplier code, visitor safety requirements or environmental reporting criteria with the enquiry. Specify which records your approval team needs and whether they must cover a particular operation or location.</p><a class="btn btn-outline" href="../quality/certificates-documents.php">Request supporting records →</a></div>
      </div>
    </section>

  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
