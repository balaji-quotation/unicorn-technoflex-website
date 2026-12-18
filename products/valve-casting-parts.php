<?php
$title = 'Valve Castings, Bodies & Bonnets | Unicorn Technoflex';
$description = 'Custom valve castings, bodies, bonnets, discs and machined components from India. Request a drawing-based casting and precision machining quotation.';
$canonicalPath = 'products/valve-casting-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Valve Casting Parts';
$applicationTitle = 'Cast bodies and covers for valves';
$applicationText = 'A valve body contains the flow passage and locates the internal components. A cover or bonnet closes the body and may guide the stem. Identify the item you need and its mating parts.';
$supplyDetails = 'Show the seat position relative to the bore, the end connections and the body-to-cover joint. Separate casting dimensions from finished dimensions and identify the surfaces included in your inspection plan.';
$orderTitle = 'Defining the supply boundary';
$orderText = 'A body, bonnet and cover may have separate drawings even when purchased together. List each item, its revision and quantity. Identify sealing surfaces that require protection during handling and transport.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.valve-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.valve-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.valve-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.valve-grid p{margin:0}
.valve-table{overflow-x:auto}.valve-table table{width:100%;border-collapse:collapse}.valve-table th,.valve-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.valve-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.valve-grid{grid-template-columns:1fr}.valve-grid article{padding:20px}.valve-table th,.valve-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Valve Casting Parts</div><span class="eyebrow">Product specifications</span><h1>Valve Casting Parts</h1><p>Custom valve castings and precision-machined components for industrial flow-control equipment, developed to approved customer drawings and agreed service requirements.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-valve-casting-parts.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Cast and machined industrial valve bodies and bonnets"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="valve-grid">
        <?php foreach ([
['01','Valve Bodies','Cast bodies with specified flow passages, end connections and seat interfaces.'],
['02','Bonnets &amp; Covers','Closure components with specified stem interfaces and body joint geometry.'],
['03','Valve Discs &amp; Gates','Flow-control components with drawing-specific sealing profiles.'],
['04','Ball Valve Components','Cast body sections and related components to approved mating dimensions.'],
['05','Seat &amp; Flange Components','Machined seating interfaces and connection components to drawing.'],
['06','Custom Valve Castings','Special cast and machined components for industrial valve assemblies.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div><p style="margin-top:20px">Component examples for enquiry purposes; availability and manufacturing feasibility are reviewed for each drawing.</p>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="valve-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Cast carbon steel, stainless steel, alloy steel, cast iron or ductile iron, subject to grade and service feasibility review.',
'Manufacturing route'=>'Investment casting or sand casting, including shell moulding or no-bake where suitable.',
'Supply condition'=>'Raw casting, rough machined or finish machined as agreed.',
'Machining'=>'CNC, VMC or HMC operations for bores, threads, flange faces and seat interfaces as required.',
'Critical features'=>'Wall thickness, flow passages, seat alignment, sealing faces and connection dimensions to drawing.',
'Service requirements'=>'Specify medium, design pressure, temperature and corrosion requirements.',
'Reference specifications'=>'Applicable material and valve standards to be identified by the buyer and reviewed before acceptance.',
'Inspection'=>'Dimensional and visual checks, material traceability, NDT or pressure testing as agreed and feasible.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="valve-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review casting geometry, pattern or core requirements, machining allowances and critical sealing interfaces.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $valvePhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/valve-casting-parts-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $valvePhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($valvePhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($valvePhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Valve casting component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include gate, globe, check, ball and butterfly valve assemblies for industrial piping, water handling and process equipment. Pressure-temperature suitability and applicable approvals must be verified for the finished valve; component supply does not establish valve certification.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Sectional drawing and connection dimensions</li><li>Service medium and specified material</li><li>Seat, flange and thread requirements</li><li>Testing, traceability and quantities</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
