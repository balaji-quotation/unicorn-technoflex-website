<?php
$title = 'Precision CNC, VMC & HMC Machining in Gujarat | Unicorn Technoflex';
$description = 'Enquire about precision machining of custom metal components. Share your blank, drawing tolerances, surface finish and quantity for a CNC machining quote.';
$canonicalPath = 'processes/machining.php';
$base = '../';
$common = __DIR__ . '/../common/';
$processName = 'Machining';
$photoPrefix = 'machining';
$overview = 'Our in-house precision machining facility includes CNC machines, vertical machining centres (VMC) and horizontal machining centres (HMC). Machining removes material from a blank to produce the dimensions and surface finish on your drawing. Turning shapes round features, while milling can produce flats, slots and pockets.';
$processHeading = 'From blank to finished component';
$processIntro = 'Follow a typical CNC machining job. For example, a shaft may need a turned diameter for a bearing and a milled slot for a key.';
$steps = [
    ['Read the finished drawing',
     'Identify the dimensions that control fit, the reference surfaces used for measurement and the required surface finish.'],
    ['Check the starting blank',
     'Confirm the material and starting size of the bar, casting or forging. Check that each surface has enough stock for the planned cuts.'],
    ['Plan the operations',
     'Choose turning, milling, drilling or other operations to suit the features. Plan how the part will be held and how tools will reach each face.'],
    ['Set up the machine',
     'Secure the blank in a chuck or fixture, fit the cutting tools and set the work reference. Check the programme against the setup before cutting.'],
    ['Rough out the shape',
     'Remove the bulk of the excess material. Leave controlled stock on critical surfaces for the finishing cuts.'],
    ['Machine the final features',
     'Finish the specified diameters, faces, bores and threads. Measure critical features during machining so the remaining cuts can be adjusted.'],
    ['Deburr and clean',
     'Remove burrs and chips, including those inside accessible holes. Preserve any edges the drawing specifies as sharp.'],
    ['Check fit and finish',
     'Inspect the finished dimensions from the drawing references. Check threads, fits and surface finish with suitable instruments and record the agreed results.'],
];
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
    <?php require $common . 'process-guide.php'; ?>
<section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Blank material and starting dimensions</li><li>Finished drawing with datums, fits and tolerances</li><li>Surface finish and inspection requirements</li><li>Quantity per batch and target delivery date</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
    <nav class="container casting-related" aria-label="Other manufacturing processes">
      <strong>Explore our other processes</strong>
      <a href="investment-casting.php">Investment Casting →</a>
      <a href="sand-casting.php">Sand Casting →</a>
      <a href="forging.php">Forging →</a>
    </nav>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
