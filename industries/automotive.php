<?php
$title = 'Automotive | Unicorn Technoflex';
$description = 'For automotive component development, identify the controlling drawing revision and the features that affect assembly fit.';
$canonicalPath = 'industries/automotive.php';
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
          <h1>Automotive</h1>
          <p>For a housing, spacer or mounting bracket, the drawing is only part of the brief. Tell us how the part locates in the assembly and which dimensions your team checks at incoming inspection.</p>
          <a class="btn btn-orange" href="../request-quote.php">Discuss your component ↗</a>
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="CNC machines used to finish metal components"></div>
      </div>
    </section>
    <section class="section section-paper">
      <div class="container">
        <div class="section-heading"><h2>Preparing an automotive component</h2></div>
        <div class="industry-topics">
          <article><h3>Assembly interfaces</h3><p>Mark locating bores, mounting faces and threaded features. Reference the same datums on the part drawing and inspection plan so both teams measure from the same points.</p></article>
          <article><h3>Sample approval</h3><p>Supply the current drawing revision and material specification. List any dimensional report, material record or customer approval needed before a sample can be released.</p></article>
          <article><h3>Production planning</h3><p>Share prototype quantities, expected order sizes and the annual forecast separately. Identify any change-control, packing or batch-identification requirements when requesting the quotation.</p></article>
        </div>
      </div>
    </section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><span class="eyebrow">Drawing review</span><h2>From sample fit to repeat orders</h2><p>For a machined spacer, specify the bore fit and face-to-face dimension, along with any finish needed where it seats against the assembly.</p>
        <a class="btn btn-outline" href="../processes/forging.php">Explore Forging →</a>
      </div>
      <div class="check-panel"><h3>What to send for a quote</h3><ul class="check-list"><li>Part and programme reference</li><li>Critical dimensions and inspection plan</li><li>Sample approval and required documentation</li><li>Annual volume and revision control</li></ul>
        <a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
