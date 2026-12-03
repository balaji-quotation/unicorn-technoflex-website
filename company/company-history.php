<?php
$title = 'Our History | Unicorn Technoflex';
$description = 'From the establishment of the Unicorn Technoflex casting foundry in 2013 to custom component enquiries in Bhojpara, Gujarat.';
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
          <p>Our story begins with the casting foundry. Today, buyers come to Unicorn Technoflex with a drawing and a choice to make: order a blank for their own shop or specify a finished component.</p>
          
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" alt="CNC machining area shown in the Unicorn Technoflex profile"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container split-section">
        <div class="section-heading"><h2>2013 · The casting foundry</h2></div>
        <div class="reading-copy"><p>Unicorn Technoflex’s company profile records 2013 as the year its casting foundry was established. The profile shows how a wax pattern, a ceramic shell and a metal pour each contribute to the finished casting.</p><a class="btn btn-outline" href="../processes/investment-casting.php">Follow the casting process →</a></div>
      </div>
    </section>
    <section class="section">
      <div class="container split-section">
        <div class="section-heading"><h2>Today · From blank to finished part</h2></div>
        <div class="reading-copy"><p>Our work in Gujarat covers investment casting, sand casting, forging and machining. A forged flange, for example, can be specified as a blank or with its bore, bolt holes and gasket face machined to the drawing.</p><a class="btn btn-outline" href="../products/forged-flanges.php">Explore forged flanges →</a></div>
      </div>
    </section>

  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
