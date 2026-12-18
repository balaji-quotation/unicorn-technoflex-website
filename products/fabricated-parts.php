<?php
$title = 'Custom Metal Fabrication & Welded Parts | Unicorn Technoflex';
$description = 'Custom fabricated metal parts, brackets, frames and welded assemblies from India. Request a drawing-based quote for cutting, forming, joining and finishing.';
$canonicalPath = 'products/fabricated-parts.php';
$base = '../';
$common = __DIR__ . '/../common/';
$productName = 'Fabricated Parts';
$applicationTitle = 'Cut, formed and joined assemblies';
$applicationText = 'A fabricated part combines sections, plate or sheet into an assembly. For a bracket or frame, the mounting points and the relationship between them often determine whether the finished part will fit.';
$supplyDetails = 'Identify the material for each item and show the bends, joints and weld details. Mark faces or holes to be machined after joining and any areas that must remain free of coating.';
$orderTitle = 'Reviewing the assembly before finishing';
$orderText = 'Provide a parts list with thicknesses and quantities alongside the assembly drawing. Highlight holes that align across multiple plates and surfaces that need checking after welding. A marked view can also identify coating masks.';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
  <?php require $common . 'header.php'; ?>
  <main>
<style>
.fabrication-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-top:1px solid #24241f;border-left:1px solid #24241f}
.fabrication-grid article{padding:28px;border-right:1px solid #24241f;border-bottom:1px solid #24241f}
.fabrication-grid h3{font-family:var(--display);font-size:28px;text-transform:uppercase;margin:12px 0}
.fabrication-grid p{margin:0}
.fabrication-table{overflow-x:auto}.fabrication-table table{width:100%;border-collapse:collapse}.fabrication-table th,.fabrication-table td{border:1px solid #24241f;padding:16px;text-align:left;vertical-align:top}.fabrication-table th{width:32%}
.page-hero-copy .btn{margin-top:24px}
@media(max-width:700px){.fabrication-grid{grid-template-columns:1fr}.fabrication-grid article{padding:20px}.fabrication-table th,.fabrication-table td{padding:10px}}
</style>
<section class="page-hero grid-paper">
      <div class="container casting-intro">
        <div class="page-hero-copy"><div class="breadcrumb"><a href="../index.php">Home</a> / Fabricated Parts</div><span class="eyebrow">Product specifications</span><h1>Fabricated Parts</h1><p>Custom fabricated metal parts and welded assemblies developed to customer drawings, with cutting, forming, joining and finishing requirements reviewed for each project.</p><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div>
        <?php $heroPhoto = 'assets/img/products/unicorn-technoflex-fabricated-parts.webp'; ?>
        <?php if (is_file(__DIR__ . '/../' . $heroPhoto)): ?>
          <div class="casting-frame"><img src="<?= htmlspecialchars($base . $heroPhoto, ENT_QUOTES) ?>" alt="Custom fabricated metal brackets, frames and welded assemblies"></div>
        <?php else: ?>
          <?php require $common . 'product-title-photo.php'; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>Components <em>we develop.</em></h2></div>
      <div class="fabrication-grid">
        <?php foreach ([
['01','Brackets &amp; Supports','Mounting brackets, support plates and attachment components.'],
['02','Frames &amp; Structures','Fabricated frames and structural assemblies to approved drawings.'],
['03','Sheet Metal Parts','Cut and formed sheet components with specified bends and profiles.'],
['04','Welded Assemblies','Multi-part assemblies with agreed joint details and welding requirements.'],
['05','Base Plates &amp; Mounts','Equipment mounting plates and fabricated bases with controlled locating features.'],
['06','Custom Fabrications','Drawing-based metal assemblies with machining and finishing as required.']
] as $item): ?><article><span class="eyebrow"><?= $item[0] ?></span><h3><?= $item[1] ?></h3><p><?= htmlspecialchars($item[2]) ?></p></article><?php endforeach; ?>
</div>
    </div></section>
    <section class="section grid-paper"><div class="container">
      <div class="section-heading"><h2>Technical <em>specifications.</em></h2></div>
      <div class="fabrication-table"><table><tbody>
      <?php foreach ([
        'Material options'=>'Mild steel, carbon steel and stainless steel, subject to grade and feasibility review.',
'Raw material forms'=>'Sheet, plate, pipe and structural sections as specified.',
'Cutting and forming'=>'Profile cutting, drilling and bending as appropriate to the drawing.',
'Joining'=>'Welding and assembly to agreed joint details and applicable requirements.',
'Machining'=>'Critical faces, bores and mounting holes as specified.',
'Surface finish'=>'Painting, coating or other finish subject to project review.',
'Tolerances'=>'Assembly dimensions, alignment, flatness and other drawing requirements.',
'Inspection'=>'Dimensional and visual inspection; weld testing and documentation as agreed.'
      ] as $label=>$value): ?><tr><th scope="row"><?= htmlspecialchars($label) ?></th><td><?= htmlspecialchars($value) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
    </div></section>
    <section class="section section-paper"><div class="container">
      <div class="section-heading"><h2>From drawing <em>to inspection.</em></h2></div>
      <div class="fabrication-grid">
      <article><span class="eyebrow">01</span><h3>Drawing Review</h3><p>Review material, geometry, quantities and critical dimensions before selecting the production route.</p></article>
      <article><span class="eyebrow">02</span><h3>Manufacturing</h3><p>Review cutting, forming, fit-up, welding sequence and any post-weld machining or finishing requirements.</p></article>
      <article><span class="eyebrow">03</span><h3>Quality Inspection</h3><p>Check agreed dimensions and documentation before dispatch. <a href="../quality/quality-inspection.php">Explore quality and inspection</a>.</p></article>
      </div>
    </div></section>
    <?php
      $fabricationPhotos = [];
      for ($slot=1;$slot<=12;$slot++) {
        foreach (['webp','jpg','png','jpeg'] as $ext) {
          $candidate='assets/img/products/fabricated-parts-'.sprintf('%02d',$slot).'.'.$ext;
          if (is_file(__DIR__.'/../'.$candidate)) { $fabricationPhotos[]=$candidate; break; }
        }
      }
    ?>
    <?php if ($fabricationPhotos): ?>
    <section class="section grid-paper"><div class="container"><div class="section-heading"><h2>Product gallery</h2></div><div class="product-photo-gallery">
      <?php foreach ($fabricationPhotos as $i=>$photo): ?><a class="product-photo-slot" href="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>"><img src="<?= htmlspecialchars($base.$photo, ENT_QUOTES) ?>" loading="lazy" alt="Fabricated metal component view <?= $i+1 ?>"></a><?php endforeach; ?>
    </div><dialog class="product-preview" aria-labelledby="preview-caption"><img alt=""><button type="button" class="preview-expand" aria-label="Enlarge photo" aria-pressed="false">⤢</button><form method="dialog" class="preview-caption"><span id="preview-caption"></span><button class="preview-close" aria-label="Close photo preview" autofocus>×</button></form></dialog></div></section>
    <?php endif; ?>
    <section class="section grid-paper"><div class="container split-section"><div class="section-heading"><h2>Industrial <em>applications.</em></h2></div><div class="reading-copy"><p><?= htmlspecialchars($applicationText) ?></p><p>Potential applications include agricultural equipment, industrial machinery, material handling systems and equipment mounting assemblies. Manufacturing route and any load-bearing or safety-critical requirements are reviewed before quotation.</p><p><?= htmlspecialchars($supplyDetails) ?></p><h3><?= htmlspecialchars($orderTitle) ?></h3><p><?= htmlspecialchars($orderText) ?></p></div></div></section>
    <section class="section section-paper"><div class="container split-section"><div class="section-heading"><h2>What to send for a quote</h2></div><div class="check-panel"><ul class="check-list"><li>Bill of materials and section sizes</li><li>Joint details and welding requirements</li><li>Assembly tolerances and finish</li><li>Inspection and packaging instructions</li></ul><a class="btn btn-orange" href="../request-quote.php">Request a Quote ↗</a></div></div></section>
</main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
