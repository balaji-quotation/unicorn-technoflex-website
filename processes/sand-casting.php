<?php
$title = 'Shell Moulding & No-Bake Casting in Gujarat | Unicorn Technoflex';
$description = 'Compare in-house shell moulding and no-bake sand casting in Gondal. Share your alloy, component weight and batch size for a manufacturing review.';
$canonicalPath = 'processes/sand-casting.php';
$base = '../';
$common = __DIR__ . '/../common/';
$processName = 'Sand Casting';
$photoPrefix = 'sand-casting';
$overview = 'Our in-house sand casting routes are shell moulding and no-bake casting. For a housing or hollow part, the internal passages and machined faces help determine the mould layout and core requirements.';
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
    <?php require $common . 'process-guide.php'; ?>
    <section class="section"><div class="container purpose-grid">
      <article id="shell-moulding" style="scroll-margin-top:8rem"><h2>Shell Moulding</h2><strong><?= (require $common . 'manufacturing-capabilities.php')['shell'][1] ?> MT/month</strong><p>Resin-coated sand cures against a heated pattern to form mould halves. The assembled shell defines the casting. Share the intended alloy, wall sections and batch size for tooling review.</p></article>
      <article id="no-bake" style="scroll-margin-top:8rem"><h2>No-Bake Casting</h2><strong><?= (require $common . 'manufacturing-capabilities.php')['no-bake'][1] ?> MT/month</strong><p>A binder hardens the sand around the pattern at room temperature. Identify any internal cores and the surfaces requiring machining so the mould layout can be reviewed against the drawing.</p><a class="btn btn-outline" href="no-bake-casting.php">Explore No-Bake Casting →</a></article>
    </div></section>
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
