<?php
$title = 'Pumps, Valves & Industrial Equipment | Unicorn Technoflex';
$description = 'For industrial equipment parts, describe what passes through the component, how it connects and which surfaces must seal or align.';
$canonicalPath = 'industries/pumps-valves-industrial-equipment.php';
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
          <div class="breadcrumb"><a href="../index.php">Home</a> / <a href="../index.php#industries">Industries</a></div>
          <h1>Pumps, Valves &amp; Industrial Equipment</h1>
          <p>For pump housings, valve bodies and connecting flanges, material selection and machined interfaces depend on what flows through the equipment and how the component is installed.</p>
          <a class="btn btn-orange" href="../request-quote.php">Discuss your component ↗</a>
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/wax-presses.webp" width="1024" height="556" alt="Wax pattern presses used in the investment casting process"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container">
        <div class="section-heading"><h2>What defines the component</h2></div>
        <div class="industry-topics">
          <article><h3>Fluid and duty</h3><p>Identify the fluid, operating temperature and pressure range. Include the specified alloy and any corrosion or erosion concerns for surfaces in contact with the fluid.</p></article>
          <article><h3>Connections and sealing</h3><p>Show flange drilling, thread standards, gasket faces and seal locations. Mark the surfaces supplied as cast and those requiring machining or a specified finish.</p></article>
          <article><h3>Inspection and testing</h3><p>List the inspection records you need. Where pressure testing is required, provide the governing specification, test conditions and acceptance criteria for review with the quotation.</p></article>
        </div>
      </div>
    </section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><span class="eyebrow">Drawing review</span><h2>Start with the service conditions</h2><p>For a valve body, send the section view as well as the external drawing so the internal passage, seat location and machining access can be reviewed together.</p>
        <a class="btn btn-outline" href="../processes/investment-casting.php">Explore Investment Casting →</a>
      </div>
      <div class="check-panel"><h3>What to send for a quote</h3><ul class="check-list"><li>Mating parts and assembly drawing</li><li>Fluid, pressure and temperature requirements</li><li>Machined faces and critical fits</li><li>Acceptance tests and inspection records</li></ul>
        <a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
