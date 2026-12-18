<?php
$title = 'Forged Rings, Bushes & Washers | Unicorn Technoflex';
$description = 'Custom forged rings, bushes and washers from India, supplied as forged blanks or machined components to customer drawings. Request a manufacturing quotation.';
$canonicalPath = 'products/forged-rings-bushes-washers.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Forged Rings, Bushes & Washers';
$applicationTitle = 'Annular components made to drawing';
$applicationText = 'A ring can locate or space an assembly, a bush provides a sleeve around a pin or shaft, and a washer distributes load under a fastener. The mating part determines which diameters and faces control fit.';
$supplyDetails = 'Specify the forged blank dimensions if you will finish the part yourself. For a finished item, mark bore fit, face parallelism and any concentricity, hardness or finish requirements on the drawing.';
$orderTitle = 'Choosing the delivery condition';
$orderText = 'For a bush that fits both a shaft and a housing, identify which diameter locates the part. For rings or washers ordered as blanks, distinguish the finished dimensions from the stock your machine shop needs for facing and boring.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.rings-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.rings-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.rings-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.rings-grid p{margin:0}
.rings-table{overflow-x:auto}.rings-table table{width:100%;border-collapse:collapse}.rings-table th,.rings-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.rings-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.rings-grid{grid-template-columns:1fr}.rings-grid article{padding:20px}.rings-table th,.rings-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Forged Rings, Bushes &amp; Washers</div><span class="eyebrow">Product specifications</span><h1>Forged Rings, Bushes &amp; Washers</h1><p>Custom metal rings, bushes and washers manufactured to customer drawings. Discuss forged blanks, machining requirements, material grades and inspection criteria with our engineering team.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-forged-rings-bushes-washers.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Forged metal rings, bushes and washers"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="rings-grid">
        <article><span class="eyebrow">01</span><h3>Forged Rings</h3><p>Annular blanks and machined rings for locating, spacing and supporting mechanical assemblies.</p></article>
        <article><span class="eyebrow">02</span><h3>Bushes</h3><p>Sleeve-type components for shaft and pin assemblies, with bore and outside diameter controlled to drawing.</p></article>
        <article><span class="eyebrow">03</span><h3>Washers</h3><p>Custom load-distribution and spacer components with specified thickness, flatness and bore dimensions.</p></article>
      </div>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="rings-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Carbon steel, alloy steel and stainless steel; grade subject to feasibility review.',
        'Manufacturing route'=>'Forging and machining as appropriate to geometry and order requirements.',
        'Supply condition'=>'Forged blank, rough machined or finish machined, as agreed.',
        'Dimensions'=>'Inside diameter, outside diameter and thickness to approved drawing.',
        'Tolerances'=>'Bore fit, concentricity, flatness and parallelism to agreed drawing.',
        'Heat treatment'=>'As specified and agreed during technical review.',
        'Inspection'=>'Dimensional checks, material documentation and additional tests as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From forging <em>to inspection.</em></h2></div>
      <div class="rings-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Plan forging, machining allowances and finishing operations according to the approved requirements.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $ringPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/forged-rings-bushes-washers-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $ringPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($ringPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($ringPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Forged rings, bushes and washers product view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include agricultural equipment, industrial machinery, automotive assemblies and pump or valve equipment, subject to the component design.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Inside diameter, outside diameter and thickness</li><li>Required concentricity and surface finish</li><li>Material, hardness or heat treatment specification</li><li>Blank or finished supply and order quantity</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
