<?php
$title = 'Custom Metal Part Development Guide | Unicorn Technoflex';
$description = 'Learn how custom cast, forged and machined components are developed from drawing review through tooling, sample approval, inspection and production.';
$canonicalPath = 'resources/part-development-guide.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
<?php require $common . 'header.php'; ?>
<style>
.utf-development .pd-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;list-style:none;padding:0;margin:30px 0 0}
.utf-development .pd-steps li{border:1px solid var(--line,#bcb8ae);border-top:3px solid #fa8f2f;padding:clamp(18px,2.5vw,32px);background:var(--paper,#f3f0e9)}
.utf-development .pd-number{display:inline-block;font-weight:800;color:#171714;background:#fa8f2f;padding:7px 12px;margin-bottom:16px}
.utf-development .pd-steps h3{margin:0 0 12px}
.utf-development .pd-steps p{margin:0;line-height:1.65}
.utf-development .hero-actions{display:flex;flex-wrap:wrap;gap:12px}
.utf-development .hero-actions .btn{display:inline-flex;align-items:center;justify-content:center;min-height:54px;box-sizing:border-box;text-align:center;line-height:1.2}
.utf-development #development-steps{scroll-margin-top:110px}
@media(max-width:900px){.utf-development .pd-steps{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.utf-development .pd-steps{grid-template-columns:1fr}.utf-development .hero-actions .btn{width:100%}}
</style>
<main class="utf-development">
<section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy">
<div class="breadcrumb"><a href="../index.php">Home</a> / Resources / Part Development Guide</div>
<span class="eyebrow">Buyer resources</span>
<h1>Part Development Guide</h1>
<p>Understand how your custom metal component moves from an initial drawing to an approved sample and repeat production. Agree on material, manufacturing requirements and inspection criteria at each stage.</p>
<div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php#quoteForm">Request a Quote ↗</a><a class="btn btn-outline" href="#development-steps">Development Steps ↓</a></div>
</div><div class="casting-frame"><img src="../assets/img/unicorn-technoflex-custom-metal-part-development-guide.webp" alt="Unicorn Technoflex custom metal component development and engineering review" loading="eager"></div></div></section>
<section class="section section-paper" id="development-steps"><div class="container">
<div class="section-heading"><div><span class="eyebrow">Step by step</span><h2>From drawing to <em>production.</em></h2></div><p>A typical development route for cast, forged and machined components. The exact stages depend on your drawing and agreed supply scope.</p></div>
<ol class="pd-steps">
<li><span class="pd-number">01</span><h3>Submit your requirements</h3><p>Share the latest drawing, material grade, application, critical dimensions, sample quantity and expected annual demand.</p></li>
<li><span class="pd-number">02</span><h3>Review manufacturing feasibility</h3><p>Review the component geometry, material and suitable casting, forging or machining route. Identify critical features and any drawing clarifications.</p></li>
<li><span class="pd-number">03</span><h3>Agree the quotation</h3><p>Confirm the supply condition, tooling and sample costs, unit price, inspection requirements and delivery terms.</p></li>
<li><span class="pd-number">04</span><h3>Prepare tooling and process plan</h3><p>Where required, agree tooling design, machining allowances, fixtures and the sample development schedule before manufacture.</p></li>
<li><span class="pd-number">05</span><h3>Manufacture first samples</h3><p>Produce the agreed sample quantity using the planned manufacturing route, including specified machining and finishing operations.</p></li>
<li><span class="pd-number">06</span><h3>Inspect and review samples</h3><p>Check agreed dimensions and material requirements. Review inspection records and carry out buyer fit trials where required.</p></li>
<li><span class="pd-number">07</span><h3>Resolve changes and approve</h3><p>Record any discrepancies, agree drawing or tooling changes and obtain written approval of the production revision.</p></li>
<li><span class="pd-number">08</span><h3>Release production</h3><p>Confirm order quantity, approved revision, inspection scope, packing and delivery schedule before releasing the production batch.</p></li>
<li><span class="pd-number">09</span><h3>Repeat orders and traceability</h3><p>Reference the approved part number and revision on repeat orders. Flag any changes to material, design or acceptance requirements.</p></li>
</ol></div></section>
<section class="section"><div class="container split-section">
<div class="split-copy"><span class="eyebrow">Before development</span><h2>What we need from you</h2><p>A complete enquiry helps us review the manufacturing route and prepare a quotation that reflects your actual component requirements.</p><div class="hero-actions"><a class="btn btn-outline" href="drawing-submission-guide.php">Drawing Submission Guide →</a></div></div>
<div class="check-panel"><h3>Development enquiry checklist</h3><ul class="check-list"><li>Part number, latest drawing revision and CAD model if available</li><li>Material grade, heat treatment and surface finish</li><li>Critical tolerances, mating features and application</li><li>Sample quantity, batch size and annual demand</li><li>Inspection documents, delivery destination and target date</li></ul></div></div></section>
<section class="section section-paper"><div class="container split-section">
<div class="split-copy"><span class="eyebrow">Sample approval</span><h2>Approve before production</h2><p>Match the sample and inspection report to the same drawing revision. Record fit trial results, open issues and any changes before authorising the production batch.</p></div>
<div class="check-panel"><h3>Sample approval checklist</h3><ul class="check-list"><li>Confirm sample identity and drawing revision</li><li>Review agreed dimensional and material records</li><li>Record accepted features and outstanding changes</li><li>Agree any revised tooling costs and timing</li><li>Provide written production release</li></ul><div class="hero-actions"><a class="btn btn-outline" href="../quality/quality-inspection.php">Quality &amp; Inspection →</a></div></div></div></section>
<section class="section"><div class="container split-section"><div class="split-copy"><span class="eyebrow">Repeat production</span><h2>Keep your approved part consistent</h2><p>Reference the approved part and revision on every repeat order. Changes to alloy, coating, mating parts or acceptance criteria should be reviewed before the next batch is scheduled.</p></div><div class="check-panel"><h3>Confirm your next order</h3><ul class="check-list"><li>Batch size, unit price and tooling terms</li><li>Lot identification and inspection records</li><li>Packing method, destination and agreed dispatch date</li></ul></div></div></section>
<section class="section section-paper"><div class="container split-section"><div class="split-copy"><span class="eyebrow">Start your project</span><h2>Have a component to develop?</h2><p>Send your drawing or describe your application so we can review the next steps together.</p></div><div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php#quoteForm">Request a Quote ↗</a><a class="btn btn-outline" href="faq.php">Read FAQs →</a></div></div></section>
</main>
<?php require $common . 'footer.php'; ?>
</body>
</html>
