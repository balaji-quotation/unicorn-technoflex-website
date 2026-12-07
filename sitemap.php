<?php
$title = 'Sitemap | Unicorn Technoflex';
$description = 'Browse Unicorn Technoflex manufacturing processes, product categories, component specifications, quality documents and quotation guides.';
$canonicalPath = 'sitemap.php';
$base = '';
$common = __DIR__ . '/common/';
require_once $common . 'product-categories.php';
$groups = [
    'Start here' => ['' => 'Home', 'contact.php' => 'Contact & directions', 'request-quote.php' => 'Request a quote'],
    'Manufacturing processes' => [],
    'Product categories' => [],
    'Component specifications' => [],
    'Industries' => [],
    'Quality' => [],
    'Buyer resources' => [],
    'Company' => [],
];
$sections = [
    'company' => 'Company', 'processes' => 'Manufacturing processes',
    'products' => 'Component specifications', 'industries' => 'Industries',
    'quality' => 'Quality', 'resources' => 'Buyer resources',
];
$labels = [
    'about' => 'About Unicorn Technoflex', 'join-us' => 'Careers',
    'facilities-machinery' => 'Facilities & capacity', 'machining' => 'CNC, VMC & HMC machining',
    'faq' => 'Frequently asked questions', 'quality-inspection' => 'Quality & inspection',
    'certificates-documents' => 'Certificates & documents',
    'pumps-valves-industrial-equipment' => 'Pumps, valves & industrial equipment',
];
foreach (require $common . 'public-routes.php' as $url) {
    if (!str_contains($url, '/')) continue;
    [$path, $category] = array_pad(explode('?type=', $url, 2), 2, '');
    if (isset($productCategories[$category])) {
        $groups['Product categories'][$url] = $productCategories[$category][0];
        continue;
    }
    $slug = basename($path, '.php');
    $groupName = $sections[dirname($path)];
    $groups[$groupName][$url] = $productFamilies[$slug][0] ?? $labels[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
}
$groups['Manufacturing processes']['processes/sand-casting.php#shell-moulding'] = 'Shell moulding';
$groups['Manufacturing processes']['processes/sand-casting.php#no-bake'] = 'No-bake casting';
?>
<!doctype html>
<html lang="en">
<?php require $common . 'head.php'; ?>
<body id="top" data-root="">
  <?php require $common . 'header.php'; ?>
  <main class="page-hero grid-paper">
    <div class="container">
      <div class="breadcrumb"><a href="./">Home</a> / Sitemap</div>
      <h1>Sitemap</h1>
      <div class="site-directory">
        <?php foreach ($groups as $groupName => $links): ?>
          <nav aria-label="<?= htmlspecialchars($groupName) ?>">
            <h2><?= htmlspecialchars($groupName) ?></h2>
            <?php foreach ($links as $url => $linkLabel): ?>
              <a href="<?= htmlspecialchars($url ?: './') ?>"><?= htmlspecialchars($linkLabel) ?></a>
            <?php endforeach; ?>
          </nav>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
  <?php require $common . 'footer.php'; ?>
</body>
</html>
