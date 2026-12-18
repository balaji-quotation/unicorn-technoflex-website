<?php
$title = 'Pump Castings, Housings & Covers | Unicorn Technoflex';
$description = 'Custom pump castings, casings, impellers, covers and machined housings from India. Request a drawing-based casting and precision machining quotation.';
$canonicalPath = 'products/pump-casting-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Pump Casting Parts';
$applicationTitle = 'Cast housings and covers for pumps';
$applicationText = 'A pump casing directs fluid through the pump. Its cover, joint faces and locating bores must fit the adjoining components. Section views help explain the shape of passages hidden inside the casting.';
$supplyDetails = 'For a raw casting, show machining stock on faces and bores. For a finished housing, specify the reference faces, bore alignment, gasket areas and any leak-test acceptance criteria.';
$orderTitle = 'Housing and cover alignment';
$orderText = 'Show the joint between the housing and its cover, including locating steps or dowels. Identify surfaces machined together and whether the housing and cover must be supplied as a matched pair.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.pump-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.pump-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.pump-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.pump-grid p{margin:0}
.pump-table{overflow-x:auto}.pump-table table{width:100%;border-collapse:collapse}.pump-table th,.pump-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.pump-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.pump-grid{grid-template-columns:1fr}.pump-grid article{padding:20px}.pump-table th,.pump-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Pump Casting Parts</div><span class="eyebrow">Product specifications</span><h1>Pump Casting Parts</h1><p>Custom pump castings and precision-machined components for industrial fluid handling equipment, developed to customer drawings and agreed operating conditions.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-pump-casting-parts.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Cast and machined pump housings and components"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="pump-grid">
        <?php foreach ([
['01','Pump Casings','Cast casings with specified internal flow passages and connection geometry.'],
['02','Impellers','Drawing-specific impeller castings with reviewed vane geometry and balancing requirements.'],
['03','Pump Covers','End covers and casing closures with specified sealing and locating faces.'],
['04','Bearing Housings','Cast and machined housings with controlled bearing bores and mounting features.'],
['05','Diffusers &amp; Flow Components','Internal flow-guiding components subject to geometry and casting feasibility.'],
['06','Custom Pump Parts','Special cast and machined components developed to approved customer drawings.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div><p style="margin-top:20px">Component examples for enquiry purposes; availability and manufacturing feasibility are reviewed for each drawing.</p>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="pump-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Cast iron, ductile iron, cast steel or stainless steel, subject to alloy and service feasibility review.',
'Manufacturing route'=>'Investment casting or sand casting, including shell moulding or no-bake where suitable.',
'Supply condition'=>'Raw casting, rough machined or finish machined as agreed.',
'Machining'=>'CNC, VMC or HMC operations for bores, mounting faces and sealing interfaces as required.',
'Critical features'=>'Wall thickness, internal passages, bore alignment, sealing faces and mounting dimensions to drawing.',
'Service requirements'=>'Specify fluid, temperature, pressure and corrosion or wear requirements.',
'Impeller requirements'=>'Specify balance criteria and rotational speed where applicable; testing scope subject to agreement.',
'Inspection'=>'Dimensional and visual checks, material documentation and leak or pressure testing as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="pump-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review pattern and core requirements, casting route, machining allowances and critical sealing interfaces.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $pumpPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/pump-casting-parts-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $pumpPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($pumpPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($pumpPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Pump casting component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include industrial centrifugal pumps, water handling, agricultural irrigation, process equipment and fluid-transfer systems. Hydraulic performance, pressure ratings and service suitability require separate verification for the finished pump.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Section views and mating part details</li><li>Fluid exposure and material grade</li><li>Critical bores, sealing faces and machining allowances</li><li>Leak test or inspection criteria</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
