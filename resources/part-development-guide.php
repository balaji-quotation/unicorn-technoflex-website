<?php
$title = 'Part Development Guide | Unicorn Technoflex';
$description = 'Follow a custom metal part from feasibility and tooling review through sample approval, production release and repeat orders.';
$canonicalPath = 'resources/part-development-guide.php';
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
      <div class="breadcrumb"><a href="../index.php">Home</a> / Resources / Part Development Guide</div>
      <h1>Part Development Guide</h1><p>A sample order should answer a specific question. Will the housing locate on its mounting face? Will the mating pin fit after coating? Agree on that question and the evidence needed to answer it before committing to tooling.</p>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From first drawing to first sample</h2></div>
      <div class="industry-topics">
        <article><h3>1. Define the supply scope</h3><p>Send the revision, application and expected batch size. Specify whether you need a rough blank, a partly machined component or a finished part. List operations your own workshop will complete.</p></article>
        <article><h3>2. Review the quotation</h3><p>Compare material, process route and finishing operations against your drawing. Separate one-time tooling and sample costs from the repeat unit price. Resolve allowances, inspection requirements and delivery terms in writing.</p></article>
        <article><h3>3. Agree the sample plan</h3><p>Set the sample quantity and identify the drawing features to measure. Agree who checks the fit, which records accompany the samples and who can authorise the next stage.</p></article>
      </div>
    </div></section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>Release the production revision</h2><p>During a fit trial, record the sample identity, mating part and drawing revision. If a bore needs to move, issue a marked change and agree which features require a new sample. Keep the approval record with the purchasing specification.</p></div>
      <div class="check-panel"><h3>Sample approval checklist</h3><ul class="check-list"><li>Match the sample and inspection report to the same drawing revision.</li><li>Record accepted features, open issues and the person responsible for each action.</li><li>Confirm any revised tooling cost or timing before authorising a change.</li><li>Release the production quantity against the approved revision.</li></ul>
        <div class="hero-actions"><a class="btn btn-outline" href="../quality/quality-inspection.php">Review inspection stages →</a></div>
      </div>
    </div></section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>Place a repeat order</h2><p>Reference the previously approved part and revision on your purchase order. A change to the alloy, coating or mating part may affect the earlier approval. Flag it before the next batch is scheduled.</p></div>
      <div class="check-panel"><h3>Confirm before issuing the order</h3><ul class="check-list"><li>Quoted batch size, unit price and tooling terms</li><li>Required lot identification, certificates and inspection records</li><li>Packing method, delivery destination and agreed dispatch date</li></ul>
        <div class="hero-actions"><a class="btn btn-outline" href="../request-quote.php#quoteForm">Request a Quote →</a></div>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
