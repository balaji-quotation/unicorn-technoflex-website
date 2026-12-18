<?php
$title = 'Hydrant Valve Bodies & Machined Components | Unicorn Technoflex';
$description = 'Custom hydrant valve bodies, bonnets, outlet connections and machined components from India. Request a drawing-based casting and machining quotation.';
$canonicalPath = 'products/hydrant-valves.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Hydrant Valves';
$applicationTitle = 'Hydrant valve bodies and interfaces';
$applicationText = 'The valve body connects the water supply to the outlet. The seat and closure control flow, while the inlet and outlet must match the installation. Identify the exact component or assembly covered by your enquiry.';
$supplyDetails = 'Mark the seat, stem alignment and connection faces that require machining after casting. For an assembly enquiry, include the test procedure, acceptance criteria and any approval required for the intended installation.';
$orderTitle = 'Body casting or valve assembly?';
$orderText = 'For a body only, indicate the surfaces your team will machine. For an assembled valve, list the spindle, seat, outlet fitting and operating hardware covered by the order. A marked assembly view helps separate supplied items from mating equipment.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.hydrant-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.hydrant-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.hydrant-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.hydrant-grid p{margin:0}
.hydrant-table{overflow-x:auto}.hydrant-table table{width:100%;border-collapse:collapse}.hydrant-table th,.hydrant-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.hydrant-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.hydrant-grid{grid-template-columns:1fr}.hydrant-grid article{padding:20px}.hydrant-table th,.hydrant-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Hydrant Valves</div><span class="eyebrow">Product specifications</span><h1>Hydrant Valves</h1><p>Custom cast and machined hydrant valve components for water distribution and fire protection equipment, developed to approved customer drawings and agreed acceptance requirements.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-hydrant-valves.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Cast and machined hydrant valve components"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="hydrant-grid">
        <?php foreach ([
['01','Valve Bodies','Cast body geometries with specified inlet, outlet and internal flow passages.'],
['02','Bonnets &amp; Covers','Closure components with agreed mounting and stem interfaces.'],
['03','Outlet Connections','Outlet adapters and connection components to specified mating profiles.'],
['04','Inlet Flanges','Flanged connection components with specified bolt pattern and sealing face.'],
['05','Seat Components','Machined seat interfaces and closure components to approved drawings.'],
['06','Custom Valve Parts','Drawing-specific cast or machined components for hydrant assemblies.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div><p style="margin-top:20px">Component examples for enquiry purposes; supply scope and availability are subject to technical review.</p>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="hydrant-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Cast iron, ductile iron, cast steel or stainless steel as specified, subject to manufacturing and service feasibility.',
'Manufacturing route'=>'Sand casting or investment casting and precision machining as appropriate.',
'Supply condition'=>'Raw casting or machined component as agreed.',
'Connection details'=>'Inlet and outlet size, flange pattern, thread and mating profile to drawing.',
'Critical features'=>'Seat geometry, stem alignment, sealing faces and wall thickness as specified.',
'Service requirements'=>'Specify working pressure, temperature, medium and applicable product standard.',
'Surface protection'=>'Coating and corrosion protection requirements subject to review.',
'Inspection'=>'Dimensional and visual checks; pressure testing and other acceptance tests as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="hydrant-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review casting geometry, machining allowances, connection faces and critical sealing interfaces.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $hydrantPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/hydrant-valves-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $hydrantPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($hydrantPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($hydrantPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Hydrant valve component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include fire protection equipment, industrial water networks and hydrant assemblies. Finished valve performance, pressure ratings and applicable fire-safety approvals must be verified for the intended installation; component supply does not establish approval of a complete valve.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Inlet and outlet connection drawings</li><li>Seat dimensions and machined faces</li><li>Material grade and specified pressure test</li><li>Applicable approvals, quantities and delivery location</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
