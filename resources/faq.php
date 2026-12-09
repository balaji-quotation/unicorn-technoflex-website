<?php
$title = 'Casting, Forging & Machining FAQs | Unicorn Technoflex';
$description = 'Find answers about drawings, tooling costs, minimum order quantities, sample approval, inspection reports and shipping for custom metal components.';
$canonicalPath = 'resources/faq.php';
$base = '../';
$common = __DIR__ . '/../common/';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <style>
.faq-hero .faq-hero-grid{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(0,1fr);align-items:center;gap:clamp(24px,4vw,70px)}
.faq-hero .faq-hero-text{min-width:0}
.faq-hero .faq-hero-text h1{font-size:clamp(42px,5vw,90px);line-height:1.04}
.faq-hero .faq-hero-photo{margin:0;min-width:0}
.faq-hero .faq-hero-photo img{display:block;width:100%;aspect-ratio:16/10;object-fit:cover}
@media(max-width:767px){.faq-hero .faq-hero-grid{grid-template-columns:1fr;gap:24px}.faq-hero .faq-hero-text h1{font-size:clamp(38px,8vw,60px)}}
</style>
<section class="page-hero grid-paper faq-hero"><div class="container page-hero-copy faq-hero-grid"><div class="faq-hero-text">
      <div class="breadcrumb"><a href="../index.php">Home</a> / Resources / Frequently Asked Questions</div>
      <h1>Frequently Asked Questions</h1><p>Use these answers when preparing an enquiry or comparing quotations. Part-specific prices, lead times and acceptance requirements are agreed against your drawing and order quantity.</p>
    </div><figure class="faq-hero-photo"><img src="../assets/img/processes/cnc-machining.webp" alt="CNC machining of custom industrial metal components" fetchpriority="high"></figure></div></section>
    <section class="section section-paper"><div class="container utf-faq">
<style>.utf-faq .faq-tools{display:grid;gap:16px;margin-bottom:36px}.utf-faq input{width:100%;padding:15px;border:1px solid #aaa;border-radius:4px;font:inherit;background:transparent;color:inherit}.utf-faq .faq-filters{display:flex;flex-wrap:wrap;gap:8px}.utf-faq .faq-filters button{font:inherit;padding:9px 14px;border:1px solid #aaa;border-radius:4px;background:transparent;color:inherit;cursor:pointer}.utf-faq .faq-filters button[aria-pressed=true]{background:#fa8f2f;color:#202020;border-color:#fa8f2f}.utf-faq .faq-group{margin-bottom:40px}.utf-faq [hidden]{display:none!important}.utf-faq :focus-visible{outline:2px solid #fa8f2f;outline-offset:3px}</style>
<div class="faq-tools"><label for="faq-search">Search frequently asked questions</label><input id="faq-search" type="search" placeholder="Search materials, tooling, MOQ, delivery..."><div class="faq-filters" role="group" aria-label="FAQ categories"><button type="button" data-filter="all" aria-pressed="true">All questions</button><button type="button" data-filter="0" aria-pressed="false">General &amp; Company</button><button type="button" data-filter="1" aria-pressed="false">Manufacturing Processes</button><button type="button" data-filter="2" aria-pressed="false">Materials &amp; Technical Requirements</button><button type="button" data-filter="3" aria-pressed="false">Tooling &amp; Product Development</button><button type="button" data-filter="4" aria-pressed="false">Quality &amp; Inspection</button><button type="button" data-filter="5" aria-pressed="false">Pricing, MOQ &amp; Lead Time</button><button type="button" data-filter="6" aria-pressed="false">Export, Packing &amp; Delivery</button></div><p id="faq-count" role="status">36 questions</p></div>
<section class="faq-group" data-category="0"><div class="section-heading"><h2>General &amp; Company</h2></div><div class="faq-list"><details class="faq-item"><summary>Do you manufacture custom metal components?</summary><p>Yes. We review customer drawings, CAD models and samples to develop components for the specified application.</p></details>
<details class="faq-item"><summary>Can I enquire with a sketch or sample?</summary><p>Yes. Share the application, approximate dimensions and mating parts. We will identify missing information before quoting.</p></details>
<details class="faq-item"><summary>Can you supply blanks and finished parts?</summary><p>Both cast or forged blanks and machined components can be reviewed against your requirements.</p></details>
<details class="faq-item"><summary>Where are your manufacturing facilities?</summary><p>Our facilities are in Gondal, Gujarat, India. See our <a href='../company/facilities-machinery.php'>facilities and machinery</a>.</p></details>
<details class="faq-item"><summary>Can I request an NDA?</summary><p>Request an NDA before sharing confidential drawings so document handling can be agreed.</p></details></div></section>
<section class="faq-group" data-category="1"><div class="section-heading"><h2>Manufacturing Processes</h2></div><div class="faq-list"><details class="faq-item"><summary>Which processes do you offer?</summary><p>Investment casting, sand casting including shell moulding and no-bake casting, forging and CNC/VMC/HMC machining.</p></details>
<details class="faq-item"><summary>When should I choose investment casting?</summary><p>It is often suitable for complex shapes and features that benefit from near-net-shape production.</p></details>
<details class="faq-item"><summary>When is sand casting suitable?</summary><p>It can suit larger or more complex cast shapes, depending on material, geometry and quantity.</p></details>
<details class="faq-item"><summary>What is shell moulding?</summary><p>A resin-coated sand shell forms the mould. Suitability depends on the component and required finish.</p></details>
<details class="faq-item"><summary>When should I consider forging?</summary><p>Forging may be appropriate where mechanical properties and grain flow are important.</p></details>
<details class="faq-item"><summary>Can you machine castings and forgings?</summary><p>Yes. Share critical dimensions, datums, threads and surface finish requirements for review.</p></details></div></section>
<section class="faq-group" data-category="2"><div class="section-heading"><h2>Materials &amp; Technical Requirements</h2></div><div class="faq-list"><details class="faq-item"><summary>Which material grades can you supply?</summary><p>Send the exact grade and applicable standard. Availability is confirmed during feasibility review.</p></details>
<details class="faq-item"><summary>Can you suggest an alternative material?</summary><p>We can review alternatives against the application; substitutions require buyer approval.</p></details>
<details class="faq-item"><summary>What tolerances can you achieve?</summary><p>Achievable tolerances depend on geometry, material and process. Identify critical features on the drawing.</p></details>
<details class="faq-item"><summary>Can I specify heat treatment?</summary><p>Yes. Include the required condition, hardness and applicable standard for review.</p></details>
<details class="faq-item"><summary>Can I request surface finishing?</summary><p>Specify coating, roughness or other finishing requirements. Feasibility is confirmed during quotation.</p></details></div></section>
<section class="faq-group" data-category="3"><div class="section-heading"><h2>Tooling &amp; Product Development</h2></div><div class="faq-list"><details class="faq-item"><summary>What information is required for a quotation?</summary><p>Provide drawing revision, material, quantities, tolerances, finish and inspection requirements. See our <a href='drawing-submission-guide.php'>drawing submission guide</a>.</p></details>
<details class="faq-item"><summary>Can tooling be quoted separately?</summary><p>Request separate pricing for tooling, samples and production components.</p></details>
<details class="faq-item"><summary>Who owns the tooling?</summary><p>Ownership, storage, maintenance and transfer arrangements are agreed in the quotation or order.</p></details>
<details class="faq-item"><summary>Can I approve samples before production?</summary><p>Agree sample quantity, acceptance criteria and written production release before the batch starts.</p></details>
<details class="faq-item"><summary>What if the drawing or sample changes?</summary><p>Share the revised drawing or measured discrepancy so tooling, pricing and timing can be reviewed.</p></details></div></section>
<section class="faq-group" data-category="4"><div class="section-heading"><h2>Quality &amp; Inspection</h2></div><div class="faq-list"><details class="faq-item"><summary>Can I request dimensional inspection reports?</summary><p>Yes. Specify the features, sampling and report format required.</p></details>
<details class="faq-item"><summary>Can I request material certificates?</summary><p>Specify the required certificate and standard. Availability is confirmed for the quoted component.</p></details>
<details class="faq-item"><summary>Can you provide PPAP or first article documentation?</summary><p>Share the required submission level or report format for feasibility and pricing review.</p></details>
<details class="faq-item"><summary>Can I specify special testing?</summary><p>Identify the test method, acceptance criteria and sampling requirements before quotation.</p></details>
<details class="faq-item"><summary>How are nonconforming samples handled?</summary><p>Share the sample identification and measured result so corrective action and any resubmission can be agreed.</p></details></div></section>
<section class="faq-group" data-category="5"><div class="section-heading"><h2>Pricing, MOQ &amp; Lead Time</h2></div><div class="faq-list"><details class="faq-item"><summary>What is your minimum order quantity?</summary><p>Practical batch size depends on material, tooling and setup. Share trial, batch and annual quantities.</p></details>
<details class="faq-item"><summary>How is component pricing calculated?</summary><p>Material, geometry, manufacturing steps, tooling, quantity and inspection requirements influence pricing.</p></details>
<details class="faq-item"><summary>How long does development take?</summary><p>Timing depends on feasibility, tooling and sample approval. Request a project-specific schedule.</p></details>
<details class="faq-item"><summary>Can I request trial and production prices?</summary><p>Yes. Provide separate quantities so each stage can be reviewed.</p></details>
<details class="faq-item"><summary>Can I reorder an existing component?</summary><p>Provide the previous part reference, drawing revision and required quantity for confirmation.</p></details></div></section>
<section class="faq-group" data-category="6"><div class="section-heading"><h2>Export, Packing &amp; Delivery</h2></div><div class="faq-list"><details class="faq-item"><summary>Do you work with overseas buyers?</summary><p>We welcome international enquiries for custom metal components.</p></details>
<details class="faq-item"><summary>Which delivery terms can I request?</summary><p>Specify your preferred Incoterms rule and named destination for quotation review.</p></details>
<details class="faq-item"><summary>Can I specify export packing?</summary><p>Yes. Share packing restrictions, corrosion protection and handling requirements.</p></details>
<details class="faq-item"><summary>Can I request shipping documents?</summary><p>List the required commercial and shipping documents before order confirmation.</p></details>
<details class="faq-item"><summary>How do I start an enquiry?</summary><p>Submit your drawing and requirements through our <a href='../request-quote.php#quoteForm'>Request a Quote</a> page.</p></details></div></section>
<p id="faq-empty" hidden>No matching questions. Try another search or select All questions.</p>
<script>(function(){const root=document.querySelector('.utf-faq');const input=root.querySelector('#faq-search');const buttons=Array.from(root.querySelectorAll('[data-filter]'));let category='all';function filter(){const query=input.value.trim().toLowerCase();let total=0;root.querySelectorAll('.faq-group').forEach(group=>{let count=0;group.querySelectorAll('.faq-item').forEach(item=>{const show=(category==='all'||group.dataset.category===category)&&item.textContent.toLowerCase().includes(query);item.hidden=!show;if(show)count++;});group.hidden=count===0;total+=count;});root.querySelector('#faq-count').textContent=total+' question'+(total===1?'':'s');root.querySelector('#faq-empty').hidden=total!==0;}buttons.forEach(button=>button.addEventListener('click',()=>{category=button.dataset.filter;buttons.forEach(b=>b.setAttribute('aria-pressed',String(b===button)));filter();}));input.addEventListener('input',filter);})();</script>
    </div></section>
    <section class="section"><div class="container split-section">
      <div class="split-copy"><h2>Have a part-specific question?</h2><p>Describe the decision you need to make. For example, ask for pricing for a machined blank and a finished component at the same batch size.</p></div>
      <div class="check-panel"><h3>Include with your question</h3><ul class="check-list"><li>Part reference and revision, if available</li><li>Sample and production quantities</li><li>The cost, inspection or delivery point you need clarified</li></ul>
        <div class="hero-actions"><a class="btn btn-outline" href="../request-quote.php#quoteForm">Request a Quote →</a>
<a class="btn btn-outline" href="drawing-submission-guide.php">Drawing guide →</a></div>
      </div>
    </div></section>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
