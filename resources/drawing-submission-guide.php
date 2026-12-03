<?php
$title = 'Drawing Submission Guide | Unicorn Technoflex';
$description = 'Prepare a quotation pack for a casting, forging or machined part, including revision control, critical features, quantities and inspection records.';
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
    <section class="page-hero grid-paper"><div class="container page-hero-copy">
      <div class="breadcrumb"><a href="../index.php">Home</a> / Resources / Drawing Submission Guide</div>
      <h1>Drawing Submission Guide</h1><p>Send the drawing your receiving inspector will use to accept the part. Add a short note about how the component fits or moves in service. Together, these tell us what to manufacture and which features matter most.</p>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>What belongs in your drawing pack?</h2></div>
      <div class="industry-topics">
        <article><h3>Drawing and model</h3><p>Include the part number, revision, units and a legible dimensioned PDF. A section view helps explain an internal passage. If a 3D model is available, identify its revision and tell us which file governs if the two differ.</p></article>
        <article><h3>Material and finish</h3><p>Give the material grade and governing specification. Identify heat treatment, coating and any surfaces to mask. On a casting or forging, distinguish the surfaces supplied as formed from those to be machined.</p></article>
        <article><h3>Fit and inspection</h3><p>Identify mating faces, datums, bore fits and sealing surfaces. Mark where a tolerance applies after coating. Specify the checks and records needed for sample approval and for subsequent lots.</p></article>
      </div>
    </div></section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>An example of a useful enquiry</h2><p>“Pump housing PH-24, revision C. Please quote five samples and batches of 200. The bore locates the shaft relative to mounting face A. The section view shows the internal passage. Please include a sample dimensional report and quote packing for delivery to Pune.”</p></div>
      <div class="check-panel"><h3>Add the commercial details</h3><ul class="check-list"><li>Sample quantity, batch size and expected repeat demand</li><li>Delivery destination and required arrival date</li><li>Any separate tooling, machining, testing or packing prices you need</li></ul>
        <div class="hero-actions"><a class="btn btn-outline" href="part-development-guide.php">Plan sample approval →</a></div>
      </div>
    </div></section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>Before you share a confidential drawing</h2><p>Select the NDA option on the quote form and send a short description first. Agree the confidentiality arrangements before sending controlled files. If a revision changes during quotation, identify the superseded file and highlight the change.</p></div>
      <div class="check-panel"><h3>Ready to submit?</h3><ul class="check-list"><li>Check that dimensions and revision notes remain readable in the exported PDF.</li><li>For email submission, the drawing field accepts a PDF up to 5 MB when available.</li><li>For a CAD model or larger drawing pack, mention the files in your enquiry and agree a transfer method.</li></ul>
        <div class="hero-actions"><a class="btn btn-outline" href="../request-quote.php#quoteForm">Request a Quote →</a></div>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
