<?php
$base = '../';
$common = __DIR__ . '/../common/';
require_once $common . 'product-categories.php';
require_once $common . 'catalogue-photo.php';
$categorySlug = $_GET['type'] ?? '';
if (!is_string($categorySlug) || !isset($productCategories[$categorySlug])) {
    header('Location: ../index.php#products');
    exit;
}
[$categoryName, $families] = $productCategories[$categorySlug];
$title = $categoryName . ' Components | Unicorn Technoflex';
$details = $categoryDetails[$categorySlug];
$description = $details['summary'];
if ($categorySlug === 'agriculture') {
    $title = 'Agricultural Machinery Castings & Machined Parts | Unicorn Technoflex';
    $description = 'Explore agricultural housings, hubs and bushes made to drawing. Review in-house casting and forging capacities, CNC machining and first-sample inspection in Gondal, Gujarat.';
}
$canonicalPath = 'products/category.php?type=' . $categorySlug;
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
<?php require $common . 'header.php'; ?>
<main>
<?php if ($categorySlug === 'agriculture'): ?>
  <?php require $common . 'agriculture-catalogue.php'; ?>
<?php else: ?>
  <section class="page-hero grid-paper">
    <div class="container casting-intro">
      <div class="page-hero-copy">
        <div class="breadcrumb"><a href="../index.php#products">Product catalogue</a> / <?= htmlspecialchars($categoryName) ?></div>
        <h1><?= htmlspecialchars($categoryName) ?></h1>
        <p><?= htmlspecialchars($description) ?></p>
      </div>
      <div class="casting-frame">
        <img src="../assets/img/categories/<?= $categorySlug ?>.webp" alt="<?= htmlspecialchars($details['alt']) ?>" width="720" height="480">
      </div>
    </div>
  </section>
  <section class="section section-paper">
    <div class="container split-section">
      <div class="section-heading"><h2>Planning your <?= htmlspecialchars($categoryName) ?> enquiry</h2></div>
      <div class="reading-copy">
        <p><?= htmlspecialchars($details['application']) ?></p>
        <p><?= htmlspecialchars($details['enquiry']) ?></p>
        <a class="btn btn-orange" href="../request-quote.php">Request a quote ↗</a>
      </div>
    </div>
  </section>
  <section class="section section-dark">
    <div class="container">
      <div class="section-heading"><h2>Related component families</h2></div>
      <div class="feature-grid product-grid family-grid">
        <?php foreach ($families as $family): ?>
          <a class="feature-card" href="<?= $family ?>.php">
            <?php if ($familyPhoto = productTitlePhoto($family)): ?>
            <img class="catalogue-photo" src="../<?= htmlspecialchars($familyPhoto) ?>" alt="" width="640" height="400" loading="lazy">
            <?php endif; ?>
            <div class="feature-copy">
              <h3><?= htmlspecialchars($productFamilies[$family][0]) ?></h3>
              <p><?= htmlspecialchars($productFamilies[$family][1]) ?></p>
              <span class="card-arrow" aria-hidden="true">↗</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
<?php endif; ?>
</main>
<?php require $common . 'footer.php'; ?>
</body>
</html>
