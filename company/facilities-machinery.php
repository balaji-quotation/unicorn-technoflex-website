<?php
$title = 'Casting, Forging & CNC Machining Facilities in Gondal | Unicorn Technoflex';
$description = 'Explore in-house manufacturing capacity in Gondal, Gujarat, including investment casting, forging, shell moulding, no-bake casting and CNC/VMC/HMC machining.';
$canonicalPath = 'company/facilities-machinery.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy">
      <div class="breadcrumb"><a href="../index.php">Home</a> / Company</div>
      <span class="eyebrow">Gondal, Gujarat</span><h1>Manufacturing Facilities &amp; Capacity</h1>
      <p>Unicorn Technoflex develops and supplies custom metal components from buyer drawings and specifications. You can enquire about an as-cast or forged blank, a machined component, or a part with agreed inspection records.</p>
      <div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php">Share your requirements ↗</a></div></div>
      <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" alt="CNC machining equipment from the Unicorn Technoflex company profile"></div>
    </div></section>
    <section class="section section-paper"><div class="container"><div class="section-heading"><h2>Our in-house <em>facilities.</em></h2>
      <p>Casting and forging capacities are expressed in metric tonnes per month. For order planning, send the component weight, alloy, batch size and required delivery date.</p></div>
      <?php require $common . 'capability-cards.php'; ?>
    </div></section>
    <section class="section"><div class="container split-section"><div class="split-copy"><h2>Plan your <em>production order.</em></h2>
      <p>For a casting or forging, identify which surfaces will be supplied as formed and which require machining. If you have a current or upcoming requirement, share your drawing or specifications for review.</p></div>
      <div class="check-panel"><h3>What to include</h3><ul class="check-list"><li>Drawing revision, material and approximate part weight</li><li>Sample quantity, repeat batch size and monthly demand</li><li>Critical tolerances, inspection records and delivery destination</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
