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
    <section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy">
      <div class="breadcrumb"><a href="../index.php">Home</a> / Resources / FAQ</div>
      <span class="eyebrow">Buyer resources</span>
      <h1>Frequently Asked Questions</h1>
      <p>Find answers about custom metal components, casting, forging, machining, tooling, quality inspection and international delivery. Prepare your enquiry with confidence.</p>
      <div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a><a class="btn btn-outline" href="#faq-questions">Explore FAQs ↓</a></div>
    </div><div class="casting-frame"><img src="../assets/img/unicorn-technoflex-cnc-vmc-machining-engineering-team.webp" alt="Unicorn Technoflex CNC and VMC machining engineering team" loading="eager"></div></div></section>
    <section class="section section-paper" id="faq-questions"><div class="container utf-faq">
<style>
.utf-faq .faq-tools{display:grid;gap:18px;margin-bottom:42px;padding:clamp(18px,3vw,32px);border:1px solid #b8b6aa;background:#f5f3ed}
.utf-faq .faq-tools label{font-weight:700;font-size:18px}
.utf-faq .faq-search-wrap{position:relative}
.utf-faq .faq-search-wrap svg{position:absolute;left:17px;top:50%;transform:translateY(-50%);pointer-events:none}
.utf-faq input{box-sizing:border-box;width:100%;min-height:54px;padding:12px 16px 12px 50px;border:1px solid #aaa;border-radius:0;font:inherit;background:#fff;color:#171714}
.utf-faq .faq-filters{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px}
.utf-faq .faq-filters button{font:inherit;font-size:15px;font-weight:600;line-height:1.35;min-height:54px;padding:10px 12px;border:1px solid #a8a69b;border-radius:0;background:transparent;color:#171714;cursor:pointer;transition:background .2s,color .2s,border-color .2s}
.utf-faq .faq-filters button:hover{border-color:#171714;background:#e8e5dc}
.utf-faq .faq-filters button[aria-pressed=true]{background:#171714;color:#fff;border-color:#171714;box-shadow:inset 0 -3px #fa8f2f}
.utf-faq #faq-count{margin:0;padding-top:12px;border-top:1px solid #d2cfc4;font-size:14px;color:#555}
.utf-faq .faq-group{margin-bottom:40px}.utf-faq [hidden]{display:none!important}.utf-faq :focus-visible{outline:2px solid #fa8f2f;outline-offset:3px}
@media(max-width:900px){.utf-faq .faq-filters{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:420px){.utf-faq .faq-filters button{font-size:13px;padding:8px;min-height:48px}}
 
.utf-faq .faq-list{display:grid;gap:0}
.utf-faq .faq-pair{display:grid;grid-template-columns:minmax(0, 2fr) minmax(0, 3fr);align-items:start;gap:0;border:0;border-bottom:1px solid #c9c6bb;background:transparent;padding:0;margin:0}
.utf-faq .faq-pair h3{font-family:inherit;font-size:clamp(16px,1.3vw,20px);font-weight:700;line-height:1.5;text-transform:none;letter-spacing:normal;margin:0;padding:24px 28px 24px 0}
.utf-faq .faq-pair .faq-answer{border-left:1px solid #c9c6bb;padding:24px 0 24px 28px;min-width:0}
.utf-faq .faq-pair .faq-answer p{margin:0;padding:0;max-width:none;line-height:1.7}
.utf-faq .faq-column-head{display:grid;grid-template-columns:2fr 3fr;background:#171714;color:#fff;border-bottom:3px solid #fa8f2f;font-weight:700}
.utf-faq .faq-column-head span{padding:12px 18px}
@media(max-width:767px){.utf-faq .faq-pair{grid-template-columns:1fr}.utf-faq .faq-pair h3{padding:18px 0 8px}.utf-faq .faq-pair .faq-answer{border-left:0;padding:0 0 18px}.utf-faq .faq-column-head{display:none}}

.utf-faq .faq-layout{display:grid;grid-template-columns:minmax(240px, 300px) minmax(0,1fr);gap:clamp(24px,4vw,60px);align-items:start}
.utf-faq .faq-tools{position:sticky;top:110px;padding:20px;gap:14px;margin:0}
.utf-faq .faq-filters{grid-template-columns:1fr;gap:6px}
.utf-faq .faq-filters button{text-align:left;min-height:44px;padding:10px 12px}
.utf-faq .faq-results{min-width:0}
.utf-faq .faq-pair{display:block;padding:18px 0}
.utf-faq .faq-pair h3{padding:0 0 8px}
.utf-faq .faq-pair .faq-answer{border:0;padding:0}
@media(max-width:900px){.utf-faq .faq-layout{grid-template-columns:1fr;gap:28px}.utf-faq .faq-tools{position:static}.utf-faq .faq-filters{grid-template-columns:repeat(2,minmax(0,1fr))}}
.utf-faq .faq-layout{overflow-anchor:none}#faq-questions{scroll-margin-top:110px}
</style>
<div class="faq-layout"><aside class="faq-tools"><label for="faq-search">Search frequently asked questions</label><div class="faq-search-wrap"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><input id="faq-search" type="search" placeholder="Search materials, tooling, MOQ, delivery..."></div><div class="faq-filters" role="group" aria-label="FAQ categories"><button type="button" data-filter="all" aria-pressed="true">All questions</button><button type="button" data-filter="0" aria-pressed="false">General &amp; Company</button><button type="button" data-filter="1" aria-pressed="false">Manufacturing Processes</button><button type="button" data-filter="2" aria-pressed="false">Materials &amp; Technical Requirements</button><button type="button" data-filter="3" aria-pressed="false">Tooling &amp; Product Development</button><button type="button" data-filter="4" aria-pressed="false">Quality &amp; Inspection</button><button type="button" data-filter="5" aria-pressed="false">Pricing, MOQ &amp; Lead Time</button><button type="button" data-filter="6" aria-pressed="false">Export, Packing &amp; Delivery</button></div><p id="faq-count" role="status">36 questions</p></aside><div class="faq-results">
<section class="faq-group" data-category="0"><div class="section-heading"><h2>General &amp; Company</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>Do you manufacture custom metal components?</h3><div class="faq-answer"><p>Yes. We review customer drawings, CAD models and samples to develop components for the specified application.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I enquire with a sketch or sample?</h3><div class="faq-answer"><p>Yes. Share the application, approximate dimensions and mating parts. We will identify missing information before quoting.</p></div></article>
<article class="faq-item faq-pair"><h3>Can you supply blanks and finished parts?</h3><div class="faq-answer"><p>Both cast or forged blanks and machined components can be reviewed against your requirements.</p></div></article>
<article class="faq-item faq-pair"><h3>Where are your manufacturing facilities?</h3><div class="faq-answer"><p>Our facilities are in Gondal, Gujarat, India. See our <a href='../company/facilities-machinery.php'>facilities and machinery</a>.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I request an NDA?</h3><div class="faq-answer"><p>Request an NDA before sharing confidential drawings so document handling can be agreed.</p></div></article></div></section>
<section class="faq-group" data-category="1"><div class="section-heading"><h2>Manufacturing Processes</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>Which processes do you offer?</h3><div class="faq-answer"><p>Investment casting, sand casting including shell moulding and no-bake casting, forging and CNC/VMC/HMC machining.</p></div></article>
<article class="faq-item faq-pair"><h3>When should I choose investment casting?</h3><div class="faq-answer"><p>It is often suitable for complex shapes and features that benefit from near-net-shape production.</p></div></article>
<article class="faq-item faq-pair"><h3>When is sand casting suitable?</h3><div class="faq-answer"><p>It can suit larger or more complex cast shapes, depending on material, geometry and quantity.</p></div></article>
<article class="faq-item faq-pair"><h3>What is shell moulding?</h3><div class="faq-answer"><p>A resin-coated sand shell forms the mould. Suitability depends on the component and required finish.</p></div></article>
<article class="faq-item faq-pair"><h3>When should I consider forging?</h3><div class="faq-answer"><p>Forging may be appropriate where mechanical properties and grain flow are important.</p></div></article>
<article class="faq-item faq-pair"><h3>Can you machine castings and forgings?</h3><div class="faq-answer"><p>Yes. Share critical dimensions, datums, threads and surface finish requirements for review.</p></div></article></div></section>
<section class="faq-group" data-category="2"><div class="section-heading"><h2>Materials &amp; Technical Requirements</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>Which material grades can you supply?</h3><div class="faq-answer"><p>Send the exact grade and applicable standard. Availability is confirmed during feasibility review.</p></div></article>
<article class="faq-item faq-pair"><h3>Can you suggest an alternative material?</h3><div class="faq-answer"><p>We can review alternatives against the application; substitutions require buyer approval.</p></div></article>
<article class="faq-item faq-pair"><h3>What tolerances can you achieve?</h3><div class="faq-answer"><p>Achievable tolerances depend on geometry, material and process. Identify critical features on the drawing.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I specify heat treatment?</h3><div class="faq-answer"><p>Yes. Include the required condition, hardness and applicable standard for review.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I request surface finishing?</h3><div class="faq-answer"><p>Specify coating, roughness or other finishing requirements. Feasibility is confirmed during quotation.</p></div></article></div></section>
<section class="faq-group" data-category="3"><div class="section-heading"><h2>Tooling &amp; Product Development</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>What information is required for a quotation?</h3><div class="faq-answer"><p>Provide drawing revision, material, quantities, tolerances, finish and inspection requirements. See our <a href='drawing-submission-guide.php'>drawing submission guide</a>.</p></div></article>
<article class="faq-item faq-pair"><h3>Can tooling be quoted separately?</h3><div class="faq-answer"><p>Request separate pricing for tooling, samples and production components.</p></div></article>
<article class="faq-item faq-pair"><h3>Who owns the tooling?</h3><div class="faq-answer"><p>Ownership, storage, maintenance and transfer arrangements are agreed in the quotation or order.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I approve samples before production?</h3><div class="faq-answer"><p>Agree sample quantity, acceptance criteria and written production release before the batch starts.</p></div></article>
<article class="faq-item faq-pair"><h3>What if the drawing or sample changes?</h3><div class="faq-answer"><p>Share the revised drawing or measured discrepancy so tooling, pricing and timing can be reviewed.</p></div></article></div></section>
<section class="faq-group" data-category="4"><div class="section-heading"><h2>Quality &amp; Inspection</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>Can I request dimensional inspection reports?</h3><div class="faq-answer"><p>Yes. Specify the features, sampling and report format required.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I request material certificates?</h3><div class="faq-answer"><p>Specify the required certificate and standard. Availability is confirmed for the quoted component.</p></div></article>
<article class="faq-item faq-pair"><h3>Can you provide PPAP or first article documentation?</h3><div class="faq-answer"><p>Share the required submission level or report format for feasibility and pricing review.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I specify special testing?</h3><div class="faq-answer"><p>Identify the test method, acceptance criteria and sampling requirements before quotation.</p></div></article>
<article class="faq-item faq-pair"><h3>How are nonconforming samples handled?</h3><div class="faq-answer"><p>Share the sample identification and measured result so corrective action and any resubmission can be agreed.</p></div></article></div></section>
<section class="faq-group" data-category="5"><div class="section-heading"><h2>Pricing, MOQ &amp; Lead Time</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>What is your minimum order quantity?</h3><div class="faq-answer"><p>Practical batch size depends on material, tooling and setup. Share trial, batch and annual quantities.</p></div></article>
<article class="faq-item faq-pair"><h3>How is component pricing calculated?</h3><div class="faq-answer"><p>Material, geometry, manufacturing steps, tooling, quantity and inspection requirements influence pricing.</p></div></article>
<article class="faq-item faq-pair"><h3>How long does development take?</h3><div class="faq-answer"><p>Timing depends on feasibility, tooling and sample approval. Request a project-specific schedule.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I request trial and production prices?</h3><div class="faq-answer"><p>Yes. Provide separate quantities so each stage can be reviewed.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I reorder an existing component?</h3><div class="faq-answer"><p>Provide the previous part reference, drawing revision and required quantity for confirmation.</p></div></article></div></section>
<section class="faq-group" data-category="6"><div class="section-heading"><h2>Export, Packing &amp; Delivery</h2></div><div class="faq-list"><article class="faq-item faq-pair"><h3>Do you work with overseas buyers?</h3><div class="faq-answer"><p>We welcome international enquiries for custom metal components.</p></div></article>
<article class="faq-item faq-pair"><h3>Which delivery terms can I request?</h3><div class="faq-answer"><p>Specify your preferred Incoterms rule and named destination for quotation review.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I specify export packing?</h3><div class="faq-answer"><p>Yes. Share packing restrictions, corrosion protection and handling requirements.</p></div></article>
<article class="faq-item faq-pair"><h3>Can I request shipping documents?</h3><div class="faq-answer"><p>List the required commercial and shipping documents before order confirmation.</p></div></article>
<article class="faq-item faq-pair"><h3>How do I start an enquiry?</h3><div class="faq-answer"><p>Submit your drawing and requirements through our <a href='../request-quote.php#quoteForm'>Request a Quote</a> page.</p></div></article></div></section>
<p id="faq-empty" hidden>No matching questions. Try another search or select All questions.</p></div></div>
<script>(function(){const root=document.querySelector('.utf-faq');const input=root.querySelector('#faq-search');const buttons=Array.from(root.querySelectorAll('[data-filter]'));let category='all';function returnToResults(){const section=document.getElementById('faq-questions');const header=document.querySelector('body > header')||document.querySelector('header');const offset=Math.max(100,header?header.getBoundingClientRect().height+20:100);const top=section.getBoundingClientRect().top+window.scrollY-offset;window.scrollTo({top:Math.max(0,top),behavior:'instant'});}function filter(){const query=input.value.trim().toLowerCase();let total=0;root.querySelectorAll('.faq-group').forEach(group=>{let count=0;group.querySelectorAll('.faq-item').forEach(item=>{const show=(category==='all'||group.dataset.category===category)&&item.textContent.toLowerCase().includes(query);item.hidden=!show;if(show)count++;});group.hidden=count===0;total+=count;});root.querySelector('#faq-count').textContent=total+' question'+(total===1?'':'s');root.querySelector('#faq-empty').hidden=total!==0;}buttons.forEach(button=>button.addEventListener('click',()=>{category=button.dataset.filter;buttons.forEach(b=>b.setAttribute('aria-pressed',String(b===button)));filter();requestAnimationFrame(returnToResults);}));input.addEventListener('input',filter);})();</script>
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
