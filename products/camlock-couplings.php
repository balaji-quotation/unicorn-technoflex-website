<?php
$title = 'Camlock Couplings & Adapters | Unicorn Technoflex';
$description = 'Custom camlock coupling bodies and adapters from India. Explore cam and groove types, casting and machining options, and request a drawing-based quotation.';
$canonicalPath = 'products/camlock-couplings.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Camlock Couplings';
$applicationTitle = 'Quick connections for fluid-transfer lines';
$applicationText = 'A camlock coupling joins a hose or pipe to a matching adapter. The cam arms draw the two halves together against a gasket. Tell us which half you need and what it connects to at each end.';
$supplyDetails = 'For a coupling body, mark the groove, gasket pocket and hose or threaded end on the drawing. Include the alloy and seal specification so the body and seal can be reviewed for the intended service.';
$orderTitle = 'Ordering matching halves';
$orderText = 'Identify the adapter and coupler separately, including their end connections. If the order includes cam arms, pins, retaining rings or gaskets, list them against the body so the quotation covers the complete set.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.camlock-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.camlock-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.camlock-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.camlock-grid p{margin:0}
.camlock-table{overflow-x:auto}.camlock-table table{width:100%;border-collapse:collapse}.camlock-table th,.camlock-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.camlock-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.camlock-grid{grid-template-columns:1fr}.camlock-grid article{padding:20px}.camlock-table th,.camlock-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Camlock Couplings</div><span class="eyebrow">Product specifications</span><h1>Camlock Couplings</h1><p>Custom cam and groove coupling bodies, adapters and connection components for industrial fluid-transfer systems, developed to customer drawings and agreed service conditions.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-camlock-couplings.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Metal cam and groove couplings and adapters"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Camlock <em>coupling types.</em></h2></div>
      <div class="camlock-grid">
        <?php foreach ([
['A','Type A','Male adapter with female thread.'],
['B','Type B','Female coupler with male thread.'],
['C','Type C','Female coupler with hose shank.'],
['D','Type D','Female coupler with female thread.'],
['E','Type E','Male adapter with hose shank.'],
['F','Type F','Male adapter with male thread.'],
['DC','Dust Cap','Cap for the male adapter.'],
['DP','Dust Plug','Plug for the female coupler.'],
['Custom','Special Components','Bodies, cam arms and mating components to drawing.']
] as $type): ?><article><span class="eyebrow"><?= htmlspecialchars($type[0]) ?></span><h3><?= htmlspecialchars($type[1]) ?></h3><p><?= htmlspecialchars($type[2]) ?></p></article><?php endforeach; ?>
</div><p style="margin-top:20px">Common configuration references for enquiry purposes. Availability and interchangeability are subject to drawing review. Dust caps and plugs must not be assumed suitable for pressure service.</p>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="camlock-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Stainless steel grades such as 304 or 316, subject to alloy and service review.',
'Manufacturing route'=>'Investment casting and precision machining where suitable.',
'Connection types'=>'Hose shank, male thread or female thread to approved drawing.',
'Nominal size'=>'Specify required nominal size and actual mating dimensions.',
'Thread specification'=>'BSP, NPT or other thread form as specified.',
'Seal requirements'=>'Specify gasket material and compatibility with service medium.',
'Operating conditions'=>'Working pressure, temperature and fluid to be reviewed before acceptance.',
'Inspection'=>'Dimensional checks, thread and mating-profile verification; leak or pressure tests only as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="camlock-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review casting geometry, machine mating profiles and threads, and confirm the required supply condition.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $camlockPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/camlock-couplings-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $camlockPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($camlockPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($camlockPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Camlock coupling component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include industrial liquid transfer, pumps, tanks, agricultural equipment and process systems. Suitability for chemicals, fuels or other media requires material, seal and operating-condition review.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Coupling type and mating profile</li><li>End connection, dimensions and seal details</li><li>Material, service medium and operating conditions</li><li>Quantity and any required testing</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
