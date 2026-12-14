<?php
$title = 'Sand Casting Types & Manufacturing in Gujarat | Unicorn Technoflex';
$description = 'Compare six sand casting methods, process steps and monthly capacity in Gondal. Share your alloy, component weight and batch size for a manufacturing review.';
$canonicalPath = 'processes/sand-casting.php';
$base = '../';
$common = __DIR__ . '/../common/';
$processName = 'Sand Casting';
$photoPrefix = 'sand-casting';
$overview = 'Combined nominal moulding capacity: 130 MT/month (50 MT shell moulding and 80 MT no-bake). Our in-house sand casting routes are shell moulding and no-bake casting. For a housing or hollow part, the internal passages and machined faces help determine the mould layout and core requirements.';
$processHeading = 'From pattern to finished casting';
$processIntro = 'Follow a typical sand casting from the pattern to inspection. Internal passages, such as the flow path in a pump housing, may need separate sand cores.';
$steps = [
    ['Review the part drawing',
     'Identify the alloy, wall sections and surfaces that need machining. These details guide where the mould will split and where extra metal is needed for finishing.'],
    ['Prepare the pattern',
     'The pattern defines the outside shape of the casting. Its dimensions allow for metal shrinkage and any material that machining will remove.'],
    ['Form the sand mould',
     'Sand is shaped around the pattern. With the pattern removed, the mould contains a cavity and channels for metal to enter and feed the part as it solidifies.'],
    ['Fit cores and close the mould',
     'If the part has an internal passage, a shaped sand core holds that space open. The mould sections are aligned and secured for pouring.'],
    ['Melt and pour the alloy',
     'The specified alloy is melted and poured into the mould. Metal flows through the channels and around any cores.'],
    ['Cool and remove the sand',
     'Once the casting has solidified and cooled sufficiently, the mould is broken apart. Core sand is cleared from internal passages.'],
    ['Cut off feed metal and finish',
     'The gates and feeders are removed and the casting is cleaned. Heat treatment or machining follows when required by the drawing.'],
    ['Inspect the casting',
     'Check the agreed dimensions, machined faces and accessible passages. Any pressure test or additional examination must be specified for the part.'],
];
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>.sand-types .section-heading{display:block}.sand-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}.sand-grid article{display:flex;flex-direction:column;min-width:0;border-right:1px solid #24241f;border-bottom:1px solid #24241f}.sand-grid img{width:100%;aspect-ratio:16/9;object-fit:cover;display:block}.sand-copy{padding:24px;display:flex;flex-direction:column;flex:1;gap:10px}.sand-copy h3{font-family:var(--display);font-size:28px;line-height:1.1;margin:0}.sand-cap{font-family:var(--display);font-size:32px;color:#a54d00}.sand-copy p{margin:0}.sand-note{font-size:13px}.sand-copy .btn{display:flex;align-items:center;justify-content:center;text-align:center;text-decoration:none!important;min-height:48px;padding:12px;margin-top:auto;line-height:1.2}.sand-copy .btn:hover{background:#fa8f2f;color:#24241f}@media(max-width:900px){.sand-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.sand-grid{grid-template-columns:1fr}}</style>
    <?php require $common . 'process-guide.php'; ?>
<section class="section section-paper sand-types"><div class="container"><div class="section-heading"><div><span class="eyebrow">Manufacturing routes</span><h2>Types of sand <em>casting.</em></h2></div><p>Compare six moulding routes. Monthly figures are indicative and do not represent guaranteed available capacity.</p></div><div class="sand-grid"><article id="green-sand"><?php $processPhoto('green-sand','hero','Green Sand Casting'); ?><div class="sand-copy"><span class="eyebrow">01 — Moist sand and clay</span><h3>Green Sand Casting</h3><small>MONTHLY PLANNING CAPACITY</small><strong class="sand-cap">90 MT/month</strong><p>Economical repeat production.</p><h4>Manufacturing process</h4><p>Mix sand, clay and water; compact around the pattern; remove pattern, assemble, pour and shake out.</p><p class="sand-note">Indicative planning capacity; manufacturing route and availability subject to confirmation.</p><a class="btn btn-outline" href="../request-quote.php">Request a Quote →</a></div></article>
<article id="dry-sand"><?php $processPhoto('dry-sand','hero','Dry Sand Casting'); ?><div class="sand-copy"><span class="eyebrow">02 — Oven-dried sand mould</span><h3>Dry Sand Casting</h3><small>MONTHLY PLANNING CAPACITY</small><strong class="sand-cap">60 MT/month</strong><p>Rigid moulds for suitable industrial castings.</p><h4>Manufacturing process</h4><p>Prepare the bonded sand mould; dry it thoroughly; assemble, pour and clean.</p><p class="sand-note">Indicative planning capacity; manufacturing route and availability subject to confirmation.</p><a class="btn btn-outline" href="../request-quote.php">Request a Quote →</a></div></article>
<article id="shell-moulding"><?php $processPhoto('shell-moulding','hero','Shell Mould Casting'); ?><div class="sand-copy"><span class="eyebrow">03 — Resin-coated sand</span><h3>Shell Mould Casting</h3><small>MONTHLY PRODUCTION CAPACITY</small><strong class="sand-cap">50 MT/month</strong><p>Repeat production and surface finish.</p><h4>Manufacturing process</h4><p>Apply sand to heated tooling; cure shell halves; assemble, pour and finish.</p><p class="sand-note">In-house manufacturing; availability subject to order review.</p><a class="btn btn-outline" href="shell-moulding.php">Explore Process →</a></div></article>
<article id="no-bake"><?php $processPhoto('no-bake','hero','No-Bake Sand Casting'); ?><div class="sand-copy"><span class="eyebrow">04 — Chemical binder</span><h3>No-Bake Sand Casting</h3><small>MONTHLY PRODUCTION CAPACITY</small><strong class="sand-cap">80 MT/month</strong><p>Complex mould layouts and larger castings.</p><h4>Manufacturing process</h4><p>Mix sand and binder; fill around pattern; cure at room temperature; assemble, pour and finish.</p><p class="sand-note">In-house manufacturing; availability subject to order review.</p><a class="btn btn-outline" href="no-bake-casting.php">Explore Process →</a></div></article>
<article id="co2-sand"><?php $processPhoto('co2-sand','hero','CO₂ Sand Casting'); ?><div class="sand-copy"><span class="eyebrow">05 — Sodium silicate</span><h3>CO₂ Sand Casting</h3><small>MONTHLY PLANNING CAPACITY</small><strong class="sand-cap">40 MT/month</strong><p>Rapid mould or core hardening.</p><h4>Manufacturing process</h4><p>Mix sand and binder; shape mould or core; harden with CO₂; assemble and pour.</p><p class="sand-note">Indicative planning capacity; manufacturing route and availability subject to confirmation.</p><a class="btn btn-outline" href="../request-quote.php">Request a Quote →</a></div></article>
<article id="lost-foam"><?php $processPhoto('lost-foam','hero','Lost Foam Casting'); ?><div class="sand-copy"><span class="eyebrow">06 — Expendable foam pattern</span><h3>Lost Foam Casting</h3><small>MONTHLY PLANNING CAPACITY</small><strong class="sand-cap">30 MT/month</strong><p>Complex shapes with fewer parting lines.</p><h4>Manufacturing process</h4><p>Prepare and coat foam pattern; embed in sand; pour metal to replace foam; cool and clean.</p><p class="sand-note">Indicative planning capacity; manufacturing route and availability subject to confirmation.</p><a class="btn btn-outline" href="../request-quote.php">Request a Quote →</a></div></article></div></div></section><section class="section"><div class="container"><div class="section-heading"><div><span class="eyebrow">Applications</span><h2>Industrial <em>components.</em></h2></div></div><div class="purpose-grid"><article><h3>Pump and valve bodies</h3><p>Internal flow passages and machined sealing faces.</p></article><article><h3>Machinery housings</h3><p>Gearbox housings, brackets and structural components.</p></article><article><h3>Quality and inspection</h3><p>Material verification, dimensional checks and agreed testing.</p><a href="../quality/quality-inspection.php">Explore quality →</a></article></div></div></section>
<section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Mark cavities, passages and core openings</li><li>Provide the material grade and estimated casting weight</li><li>Identify machined faces and the required finish</li><li>State batch size and delivery destination</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
    <nav class="container casting-related" aria-label="Other manufacturing processes">
      <strong>Explore our other processes</strong>
      <a href="investment-casting.php">Investment Casting →</a>
      <a href="forging.php">Forging →</a>
      <a href="machining.php">Machining →</a>
    </nav>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
