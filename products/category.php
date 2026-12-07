<?php
$base = '../';
$common = __DIR__ . '/../common/';
require_once $common . 'product-categories.php';
$categorySlug = $_GET['type'] ?? '';
if (!is_string($categorySlug) || !isset($productCategories[$categorySlug])) {
    header('Location: ../index.php#products');
    exit;
}
$categoryName = $productCategories[$categorySlug][0];
$catalogues = require $common . 'category-catalogues.php';
$catalogue = $catalogues[$categorySlug];
$details = $categoryDetails[$categorySlug];
$title = $catalogue['heading'] . ' | Unicorn Technoflex';
$description = $details['summary'] . ' Explore in-house processes and request a quote from Unicorn Technoflex in Gujarat.';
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
<?php require $common . 'category-catalogue.php'; ?>
</main>
<?php require $common . 'footer.php'; ?>
</body>
</html>
