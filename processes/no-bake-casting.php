<?php
$title = 'No-Bake Casting Manufacturer in Gujarat | Unicorn Technoflex';
$description = 'No-bake sand casting in Gondal, Gujarat. Explore chemically bonded sand moulding, core assembly, finishing and inspection.';
$canonicalPath = 'processes/no-bake-casting.php';
$base = '../';
$common = __DIR__ . '/../common/';

function castingPhoto(string $slot, string $label): void
{
    $stem = 'assets/img/processes/no-bake-' . $slot;
    $source = '';
    foreach (['jpg', 'webp', 'png', 'jpeg'] as $format) {
        if (is_file(dirname(__DIR__) . '/' . $stem . '.' . $format)) {
            $source = '../' . $stem . '.' . $format;
            break;
        }
    }
    ?>
    <div class="casting-frame"<?= $source === '' ? ' aria-hidden="true"' : '' ?>>
      <?php if ($source !== ''): ?>
        <img src="<?= htmlspecialchars($source, ENT_QUOTES) ?>" alt="<?= htmlspecialchars($label, ENT_QUOTES) ?>" loading="<?= $slot === 'hero' ? 'eager' : 'lazy' ?>">
      <?php endif; ?>
    </div>
    <?php
}
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<section class="page-hero grid-paper"><div class="container casting-intro"><div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / No-Bake Casting</div><span class="eyebrow">Manufacturing process</span><h1>No-Bake Casting</h1><p><strong>In-house capacity · <?= (require $common . 'manufacturing-capabilities.php')['no-bake'][1] ?> MT/month</strong></p><p>No-bake casting uses chemically bonded sand that hardens around a pattern at room temperature. Rigid expendable moulds can accommodate complex industrial components and internal passages formed by cores.</p><div class="hero-actions"><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a><a class="btn btn-outline" href="#casting-steps">See the process ↓</a></div></div><?php castingPhoto('hero', 'No-bake sand casting facility'); ?></div></section>
    <section class="section" id="casting-steps">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Step by step</span><h2>From drawing to <em>finished casting.</em></h2></div>
          <p>Follow a typical part through the foundry. Your drawing determines which finishing operations and inspection checks are needed.</p>
        </div>
        <ol class="casting-sequence">
<li><?php castingPhoto('drawing-review', 'Review the part drawing'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">01</span><div><h3>Review the part drawing</h3><p>Review alloy, wall thickness, internal passages, tolerances and machining allowances.</p></div></div></li>
<li><?php castingPhoto('pattern-making', 'Prepare the pattern and core boxes'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">02</span><div><h3>Prepare the pattern and core boxes</h3><p>Prepare tooling with suitable shrinkage and machining allowances, parting surfaces and core prints.</p></div></div></li>
<li><?php castingPhoto('sand-mixing', 'Mix sand and chemical binder'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">03</span><div><h3>Mix sand and chemical binder</h3><p>Mix foundry sand with the selected binder and hardener under controlled conditions.</p></div></div></li>
<li><?php castingPhoto('mould-making', 'Fill and cure the mould'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">04</span><div><h3>Fill and cure the mould</h3><p>Fill the mould box around the pattern and allow the chemically bonded sand to harden at room temperature.</p></div></div></li>
<li><?php castingPhoto('core-assembly', 'Remove pattern and assemble cores'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">05</span><div><h3>Remove pattern and assemble cores</h3><p>Withdraw the pattern, check the cavity, apply mould coating where required, position cores and secure the mould halves.</p></div></div></li>
<li><?php castingPhoto('metal-pouring', 'Melt and pour the metal'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">06</span><div><h3>Melt and pour the metal</h3><p>Prepare the specified alloy and pour into the assembled mould using the agreed process controls.</p></div></div></li>
<li><?php castingPhoto('shakeout-fettling', 'Cool, shake out and finish'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">07</span><div><h3>Cool, shake out and finish</h3><p>After sufficient cooling, remove sand, cut gates and risers, clean and finish the casting.</p></div></div></li>
<li><?php castingPhoto('quality-inspection', 'Machine and inspect the casting'); ?><div class="casting-step-copy"><span class="casting-number" aria-hidden="true">08</span><div><h3>Machine and inspect the casting</h3><p>Machine specified surfaces and verify dimensions, material and other agreed inspection requirements.</p></div></div></li>
</ol>
      </div>
    </section>
<section class="section section-paper"><div class="container"><div class="section-heading"><div><span class="eyebrow">Industrial applications</span><h2>Components for <em>industrial work.</em></h2></div></div><div class="purpose-grid"><article><h3>Pump &amp; valve bodies</h3><p>Housings and flow passages requiring core design and machined sealing faces.</p></article><article><h3>Machinery components</h3><p>Industrial housings, brackets and structural castings, subject to engineering review.</p></article><article><h3>Quality &amp; inspection</h3><p>Agree material tests, dimensional reports and any additional examinations before production.</p><a href="../quality/quality-inspection.php">Explore quality →</a></article></div></div></section><section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Part drawing, revision and critical dimensions</li><li>Material grade and finished weight, if known</li><li>Surfaces to machine or finish after casting</li><li>Sample quantity, annual demand and inspection requirements</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
<nav class="container casting-related" aria-label="Other manufacturing processes">
      <strong>Explore our other processes</strong>
      <a href="sand-casting.php">Sand Casting →</a>
      <a href="forging.php">Forging →</a>
      <a href="machining.php">Machining →</a>
    </nav>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
