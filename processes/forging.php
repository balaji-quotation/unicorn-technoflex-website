<?php
$title = 'Custom Forged Components in Gujarat | Unicorn Technoflex';
$description = 'Request forged blanks or finished components to drawing. Review the forging process, material specification, machining allowance and sample requirements.';
$canonicalPath = 'processes/forging.php';
$base = '../';
$common = __DIR__ . '/../common/';
$processName = 'Forging';
$photoPrefix = 'forging';
$overview = 'Our in-house forging capacity is ' . (require $common . 'manufacturing-capabilities.php')['forging'][1] . ' MT/month. A forging starts with metal shaped under compressive force. Specify whether you need a forged blank or a finished component so we can review tooling, machining allowance and sample requirements.';
$processHeading = 'From billet to forged component';
$processIntro = 'This example follows a hot impression-die forging. The alloy, part shape and supply condition determine the tooling, cooling and finishing operations.';
$steps = [
    ['Review the finished shape',
     'Identify the load-bearing features, material grade and required properties. Agree which surfaces can remain as forged and which need machining.'],
    ['Plan the dies and prepare the billet',
     'The die impressions define the forged shape. A measured length of metal stock, called a billet, supplies the metal needed to fill them.'],
    ['Heat the billet',
     'The billet is heated to the working range for its alloy so it can change shape under pressure while remaining solid.'],
    ['Preform the metal if needed',
     'For more complex parts, an initial forming operation moves metal towards thicker sections before the finishing stroke.'],
    ['Forge the final profile',
     'A hammer or press forces the hot metal into the die impressions. Some tooling allows excess metal, called flash, to escape at the die joint.'],
    ['Trim and cool',
     'Any flash is trimmed from the forging. The cooling route depends on the alloy and the properties required.'],
    ['Heat treat and machine as specified',
     'Heat treatment develops the specified properties where required. For a finished component, machining brings selected faces, holes or diameters to drawing size.'],
    ['Inspect the forging',
     'Check dimensions against the blank or finished drawing, as ordered. Confirm any required hardness checks, material tests and reports during enquiry.'],
];
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <?php require $common . 'process-guide.php'; ?>
<section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Finished drawing and any separate blank drawing</li><li>Material grade and heat treatment specification</li><li>Machining allowances and surfaces supplied as forged</li><li>Sample quantity and expected repeat volume</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
    <nav class="container casting-related" aria-label="Other manufacturing processes">
      <strong>Explore our other processes</strong>
      <a href="investment-casting.php">Investment Casting →</a>
      <a href="sand-casting.php">Sand Casting →</a>
      <a href="machining.php">Machining →</a>
    </nav>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
