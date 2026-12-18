<?php
$title = 'Precision CNC Machined Parts to Drawing | Unicorn Technoflex';
$description = 'Custom precision CNC machined parts from India. Explore CNC turning, VMC and HMC machining of castings, forgings and bar stock to customer drawings.';
$canonicalPath = 'products/machined-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Machined Parts';
$applicationTitle = 'Precision features on blanks and bar stock';
$applicationText = 'Machining produces the surfaces that locate, seal or move against another part. A shaft may need a turned bearing seat, while a housing may need a milled mounting face and a bored opening.';
$supplyDetails = 'Show how each critical feature is measured from its datum. Specify the starting material, threads, edge treatment and surface finish, along with the dimensions to be reported at inspection.';
$orderTitle = 'Quoting repeat batches';
$orderText = 'For a repeat order, share the latest revision and any agreed first-sample inspection record. Identify changes to material, mating parts or finish since the previous batch, and list the quantity needed per release.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.machined-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.machined-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.machined-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.machined-grid p{margin:0}
.machined-table{overflow-x:auto}.machined-table table{width:100%;border-collapse:collapse}.machined-table th,.machined-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.machined-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.machined-grid{grid-template-columns:1fr}.machined-grid article{padding:20px}.machined-table th,.machined-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Machined Parts</div><span class="eyebrow">Product specifications</span><h1>Machined Parts</h1><p>Precision CNC turned, VMC and HMC machined metal components developed to customer drawings, from castings, forgings and bar stock to agreed finished dimensions.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-machined-parts.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Custom CNC turned and milled metal components"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="machined-grid">
        <?php foreach ([
['01','Shafts &amp; Pins','Turned components with specified bearing seats, diameters and threads.'],
['02','Bushes &amp; Sleeves','Machined internal and external diameters with agreed fits and surface finish.'],
['03','Housings &amp; Bodies','Machined cast or forged housings with bores, mounting faces and connection features.'],
['04','Flanges &amp; Adapters','Precision machined faces, bolt patterns and mating connections.'],
['05','Blocks &amp; Brackets','Milled components with controlled mounting features and datum relationships.'],
['06','Custom Precision Parts','Drawing-specific turned and milled components for industrial assemblies.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="machined-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Carbon steel, alloy steel, stainless steel and other specified metals subject to feasibility review.',
'Starting material'=>'Castings, forgings, bar stock or other approved blanks.',
'Manufacturing route'=>'CNC turning, vertical machining centre (VMC) and horizontal machining centre (HMC) operations as appropriate.',
'Machining operations'=>'Turning, milling, drilling, boring and threading as required.',
'Dimensions and tolerances'=>'To approved drawing, including critical fits and geometric tolerances.',
'Surface finish'=>'Specified roughness, edge treatment and finishing requirements.',
'Supply condition'=>'Rough machined or finish machined as agreed.',
'Inspection'=>'Dimensional checks, thread verification and inspection documentation as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Precision machining <em>capabilities.</em></h2></div>
      <div class="machined-grid">
      <article><span class="eyebrow">01</span><h3>CNC Turning</h3><p>Turning, facing, grooving, boring and threading of rotational components to approved dimensions.</p></article>
<article><span class="eyebrow">02</span><h3>VMC Machining</h3><p>Vertical milling, drilling and machining of mounting faces, pockets and other specified features.</p></article>
<article><span class="eyebrow">03</span><h3>HMC Machining</h3><p>Horizontal machining of suitable housings and components requiring access to multiple faces.</p></article>
</div><p style="margin-top:20px"><a href="../processes/machining.php">Explore our machining process</a></p>
    </div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>Quality &amp; <em>inspection.</em></h2></div><div class="reading-copy"><p>Critical diameters, bore fits, datum relationships, threads and surface finish are reviewed against the approved drawing. Inspection methods, sampling and reporting requirements are agreed before production.</p><p><a href="../quality/quality-inspection.php">Explore quality and inspection</a></p></div></div></section>
    <?php
      $machinedPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/machined-parts-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $machinedPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($machinedPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($machinedPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Precision machined component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include automotive assemblies, agricultural equipment, pumps, valves and industrial machinery. Critical fits, functional surfaces and inspection requirements are reviewed before production.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Part number and finished drawing</li><li>Material and starting blank</li><li>Critical diameters, threads and datum relationships</li><li>Surface finish, inspection and quantity</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
