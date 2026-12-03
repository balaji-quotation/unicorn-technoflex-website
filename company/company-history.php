<?php
$title = 'Our History | Unicorn Technoflex';
$description = 'Get to know Unicorn Technoflex through its Gujarat base and the manufacturing work it undertakes today.';
$canonicalPath = 'company/company-history.php';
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
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="about.php">Company</a> / Our History</div>
          <h1>Our History</h1>
          <p>Get to know Unicorn Technoflex through its Gujarat base and the manufacturing work it undertakes today.</p>
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" alt="Workshop equipment from the Unicorn Technoflex company profile"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>Our roots in Gujarat</h2></div>
        <div class="reading-copy"><p>Unicorn Technoflex is based in Bhojpara, Gujarat. Our business centres on custom metal components made to a buyer’s drawing, from cast or forged blanks to parts with machined features.</p><p><a class="btn btn-outline" href="facilities-machinery.php">Explore facilities →</a></p></div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><h2>Getting to know your supplier</h2></div>
        <div class="reading-copy"><p>For vendor registration, tell us which company details and dated records your team needs. Use the facilities overview to start a discussion about the equipment and operations relevant to your part.</p><a class="btn btn-outline" href="../contact.php">Contact our team →</a></div>
      </div>
    </section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
