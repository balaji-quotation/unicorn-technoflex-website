<?php
$title = 'Custom Forged Flanges & Machined Blanks | Unicorn Technoflex';
$description = 'Custom forged flanges and machined flange blanks from India. Explore flange types, material options and drawing-based forging and machining enquiries.';
$canonicalPath = 'products/forged-flanges.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Forged Flanges';
$applicationTitle = 'Bolted connections for pipes and equipment';
$applicationText = 'A forged flange locates a bolted joint and provides a face for sealing. A replacement flange needs to match the mating bore, bolt pattern and gasket contact surface.';
$supplyDetails = 'Specify a forged blank if your shop will finish the part. For a machined flange, identify the face profile and finish, hole layout, bore tolerance and any marking or material documentation required.';
$orderTitle = 'Matching an existing flange';
$orderText = 'Give the standard and designation where available. For a drawing-specific flange, show the bolt circle, hole count and orientation relative to any offset feature. Identify the gasket contact area and any protective packing needed for its finished face.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.flange-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.flange-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.flange-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.flange-grid p{margin:0}
.flange-table{overflow-x:auto}.flange-table table{width:100%;border-collapse:collapse}.flange-table th,.flange-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.flange-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.flange-grid{grid-template-columns:1fr}.flange-grid article{padding:20px}.flange-table th,.flange-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Forged Flanges</div><span class="eyebrow">Product specifications</span><h1>Forged Flanges</h1><p>Custom forged flange blanks and precision-machined flanges for industrial piping and equipment assemblies, developed to approved drawings and agreed service requirements.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-forged-flanges.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Forged steel flange blanks and machined flanges"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Forged flange <em>types.</em></h2></div>
      <div class="flange-grid">
        <?php foreach ([
['01','Weld Neck Flanges','Flanges with a tapered hub for butt-weld connections.'],
['02','Slip-On Flanges','Flanges designed to fit over a pipe for welded attachment.'],
['03','Blind Flanges','Solid flanges used to close a compatible bolted connection.'],
['04','Socket Weld Flanges','Flanges with a socket for the specified pipe end.'],
['05','Threaded Flanges','Flanges with an internal thread to match the specified connection.'],
['06','Lap Joint &amp; Custom Flanges','Lap joint backing flanges and special drawing-based flange geometries.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div><p style="margin-top:20px">Common flange configurations for enquiry purposes. Availability, dimensions and service suitability are subject to technical review.</p>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="flange-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Carbon steel, alloy steel and stainless steel; grades such as ASTM A105, A182 F304/F316 or A350 LF2 may be specified for feasibility review.',
'Manufacturing route'=>'Hot forging and precision machining as appropriate to geometry.',
'Supply condition'=>'Forged blank, rough machined or finish machined as agreed.',
'Reference standards'=>'ASME B16.5, ASME B16.47, EN 1092-1 or customer drawing, subject to review.',
'Dimensions and rating'=>'Specify NPS/DN, class or PN designation, bore and bolt pattern; no pressure rating is implied.',
'Facing options'=>'Raised face, flat face or ring-type joint as specified.',
'Heat treatment'=>'As required by the approved material and governing specification.',
'Inspection'=>'Dimensional checks, material traceability and additional testing as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="flange-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review hot forging feasibility, machining allowances, bolt-hole layout and sealing-face requirements.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $flangePhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/forged-flanges-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $flangePhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($flangePhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($flangePhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Forged flange product view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include pumps, valves, industrial piping, process equipment and water systems. Pressure-temperature suitability and applicable standards must be confirmed for each order.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Flange drawing or applicable standard and designation</li><li>Bore, bolt circle and facing detail</li><li>Material grade and heat treatment</li><li>Inspection documents and order quantity</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
