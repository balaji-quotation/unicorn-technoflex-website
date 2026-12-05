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
$description = 'Explore component families for ' . $categoryName . ' and send your drawing for review.';
$canonicalPath = 'products/category.php?type=' . $categorySlug;
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="<?= $base ?>">
<?php require $common . 'header.php'; ?>
<main>
  <section class="page-hero grid-paper">
    <div class="container split-section">
      <div class="page-hero-copy">
        <div class="breadcrumb"><a href="../index.php#products">Product catalogue</a> / <?= htmlspecialchars($categoryName) ?></div>
        <h1><?= htmlspecialchars($categoryName) ?></h1>
        <p>Select a component family below to see what to include with your drawing.</p>
      </div>
      <?php require $common . 'category-links.php'; ?>
    </div>
  </section>
  <section class="section section-dark">
    <div class="container">
      <h2>Component families</h2>
      <div class="feature-grid product-grid">
        <?php foreach ($families as $family): ?>
          <a class="feature-card" href="<?= $family ?>.php">
            <img class="catalogue-photo" src="../<?= cataloguePhoto($family) ?>" alt="" width="640" height="400" loading="lazy">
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
</main>
<?php require $common . 'footer.php'; ?>
</body>
</html>
