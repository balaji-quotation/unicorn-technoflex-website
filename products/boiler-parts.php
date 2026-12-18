<?php
$title = 'Custom Boiler Parts & Supports | Unicorn Technoflex';
$description = 'Custom boiler brackets, covers, supports and auxiliary metal components from India. Request casting, forging and machining feasibility review to your drawing.';
$canonicalPath = 'products/boiler-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Boiler Parts';
$applicationTitle = 'Components for boiler assemblies';
$applicationText = 'A mounting bracket and a pressure-retaining component have different supply requirements. Identify the part on an assembly drawing and describe the temperature, medium and conditions it will encounter.';
$supplyDetails = 'For a replacement, include the drawing revision and mating features. For a pressure-boundary part, supply the governing specification, material traceability and inspection requirements for feasibility review before quotation.';
$orderTitle = 'Ordering a replacement';
$orderText = 'Use the assembly item number to distinguish similar brackets, covers or supports. For paired or handed parts, identify left and right separately. State whether the order covers the loose component or an item with welded attachments.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.boiler-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.boiler-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.boiler-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.boiler-grid p{margin:0}
.boiler-table{overflow-x:auto}.boiler-table table{width:100%;border-collapse:collapse}.boiler-table th,.boiler-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.boiler-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.boiler-grid{grid-template-columns:1fr}.boiler-grid article{padding:20px}.boiler-table th,.boiler-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Boiler Parts</div><span class="eyebrow">Product specifications</span><h1>Boiler Parts</h1><p>Custom metal components for industrial boiler assemblies and auxiliary equipment, developed to customer drawings and agreed service requirements.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-boiler-parts.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Custom metal boiler brackets, covers and supports"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="boiler-grid">
        <article><span class="eyebrow">01</span><h3>Mounting Brackets</h3><p>Custom brackets and mounting components for boiler auxiliary assemblies.</p></article>
<article><span class="eyebrow">02</span><h3>Covers &amp; Housings</h3><p>Non-pressure covers and housings developed to approved geometry and mating requirements.</p></article>
<article><span class="eyebrow">03</span><h3>Supports &amp; Fittings</h3><p>Support blocks, spacers and attachment components subject to drawing and service review.</p></article>
</div>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="boiler-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Carbon steel, alloy steel or stainless steel, subject to grade and service feasibility review.',
        'Manufacturing route'=>'Casting, forging and machining as appropriate to the approved design.',
        'Supply condition'=>'As-cast, forged or machined condition as agreed.',
        'Service conditions'=>'Design temperature, pressure, medium and loading to be specified by buyer.',
        'Tolerances'=>'Dimensions, fits and surface finish to approved drawing.',
        'Pressure boundary'=>'Separate feasibility and applicable code review required before acceptance.',
        'Inspection'=>'Dimensional inspection, material traceability and additional tests as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="boiler-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Select a suitable casting or forging route and machining operations according to approved requirements.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $boilerPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/boiler-parts-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $boilerPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($boilerPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($boilerPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Boiler component product view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include industrial steam systems, process heating equipment and boiler auxiliary assemblies. Pressure-retaining parts require separate technical and regulatory review; this page does not claim boiler-code certification.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Assembly reference and drawing revision</li><li>Design temperature and pressure where applicable</li><li>Material and traceability requirements</li><li>Inspection, certification and delivery requirements</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
