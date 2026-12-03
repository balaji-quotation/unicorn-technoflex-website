<?php
$title = 'Quality & Inspection | Unicorn Technoflex';
$description = 'Plan sample, production and dispatch inspections for custom metal components. Explore factory review topics and the quality records to request.';
$canonicalPath = 'quality/quality-inspection.php';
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
          <div class="breadcrumb"><a href="../index.php">Home</a> / Quality &amp; Inspection</div>
          <span class="eyebrow">In-house laboratory · Gondal, Gujarat</span>
          <h1>Quality &amp; Inspection</h1>
          <p>Which features decide whether your component fits and works? Mark them on the drawing. For cast, forged and machined parts, we review those features with you and agree what to check on the first sample, during production and before dispatch.</p>
          <div class="hero-actions">
            <a class="btn btn-orange" href="../request-quote.php">Discuss your inspection requirements ↗</a>
            <a class="btn btn-outline" href="certificates-documents.php">Certificates &amp; reports →</a>
          </div>
        </div>
        <div class="casting-frame"><img src="../assets/img/processes/cnc-machining.webp" width="1024" height="556" alt="CNC machining equipment pictured in the Unicorn Technoflex company profile"></div>
      </div>
    </section>

    <section class="section section-paper" aria-labelledby="inspection-stages">
      <div class="container">
        <div class="section-heading"><h2 id="inspection-stages">From drawing review <em>to dispatch.</em></h2></div>
        <div class="steps-grid">
          <article class="step-card"><span>01</span><h3>Agree the plan</h3><p>Identify the drawing revision, material grade, critical tolerances and any witness points. Agree on the measurement method and sample size before work begins.</p></article>
          <article class="step-card"><span>02</span><h3>Review a sample</h3><p>Compare the first sample with the drawing. Record measured values against their limits and resolve any deviation with the buyer before release to production.</p></article>
          <article class="step-card"><span>03</span><h3>Check the batch</h3><p>Some features become inaccessible after machining or assembly. Schedule those checks while the surfaces are exposed and record the lot or heat reference where required.</p></article>
          <article class="step-card"><span>04</span><h3>Review for release</h3><p>Match the finished parts to the order, review the agreed inspection results and confirm the disposition of any parts held for review.</p></article>
          <article class="step-card"><span>05</span><h3>Verify packing</h3><p>Specify how to protect threads, sealing faces and machined surfaces. Agree on quantity checks, package labels and any packing photographs needed before shipment.</p></article>
        </div>
      </div>
    </section>

    <section class="section" aria-labelledby="inspection-example">
      <div class="container split-section">
        <div class="split-copy"><span class="eyebrow">Inspection planning</span><h2 id="inspection-example">What makes a bore <em>acceptable?</em></h2>
          <p>A pump housing bore may meet its diameter tolerance and still sit off-centre relative to the mounting face. Mark the locating datum as well as the size limit so the inspection addresses how the housing fits the assembly.</p>
        </div>
        <div class="check-panel"><h3>Include with your enquiry</h3><ul class="check-list">
          <li>Part number, drawing revision and marked critical features</li>
          <li>Material specification, test method and acceptance limits</li>
          <li>Sample quantity and repeat inspection frequency</li>
          <li>Required report format, lot identification and release authority</li>
        </ul></div>
      </div>
    </section>

    <section class="section section-paper" aria-labelledby="factory-review">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Supplier qualification</span><h2 id="factory-review">Planning a <em>factory audit?</em></h2></div>
          <p>Send your supplier questionnaire and the part family you intend to source. We can confirm the site, operations and records available for your review.</p></div>
        <div class="industry-topics">
          <article><h3>Process capability</h3><p>For a casting supplied fully machined, trace the route from raw material to finished part. Identify where each operation takes place, which steps are subcontracted and how the lot remains identifiable.</p></article>
          <article><h3>Measurement records</h3><p>Choose a critical dimension from your drawing and ask to follow it through an inspection record. Check the instrument reference, calibration status, recorded result and applicable tolerance.</p></article>
          <article><h3>Corrective action</h3><p>Ask how a rejected lot is identified and held. Review an example showing who investigated the issue, what changed and how the team checked that the action worked.</p></article>
        </div>
      </div>
    </section>

    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>What goes in the <em>audit summary?</em></h2><p>Record the site, visit date, part family and scope. For each finding, name the record or operation reviewed. Give each open item an owner, a due date and the evidence needed for closure. This gives both purchasing and engineering a clear basis for the next decision.</p></div>
      <div class="check-panel"><h3>Quality records for your order</h3><p>Tell us whether you need a dimensional report, a material test certificate or a batch traceability record. We confirm the available documents against your part and manufacturing site at quotation.</p>
        <div class="hero-actions"><a class="btn btn-outline" href="certificates-documents.php">View document examples →</a><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
