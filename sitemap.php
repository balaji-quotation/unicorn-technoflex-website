<?php
$title = 'Sitemap | Unicorn Technoflex';
$description = 'Browse Unicorn Technoflex manufacturing processes, product categories, component specifications, quality documents and quotation guides.';
$canonicalPath = 'sitemap.php';
$base = '';
$common = __DIR__ . '/common/';
require_once $common . 'product-categories.php';
$groups = [
    'Start here' => ['' => 'Home', 'contact.php' => 'Contact & directions', 'request-quote.php' => 'Request a quote', 'blog/' => 'News and Events'],
    'Manufacturing processes' => [],
    'Product categories' => [],
    'Component specifications' => [],
    'Industries' => [],
    'Quality' => [],
    'Buyer resources' => [],
    'Company' => [],
    'Legal information' => ['privacy-policy.php' => 'Privacy Policy', 'terms-conditions.php' => 'Terms & Conditions'],
];
$sections = [
    'company' => 'Company', 'processes' => 'Manufacturing processes',
    'products' => 'Component specifications', 'industries' => 'Industries',
    'quality' => 'Quality', 'resources' => 'Buyer resources',
];
$labels = [
    'about' => 'About Unicorn Technoflex', 'join-us' => 'Careers',
    'facilities-machinery' => 'Facilities & capacity', 'machining' => 'CNC, VMC & HMC machining',
    'factory-audits' => 'Factory Audits & Supplier Verification', 'faq' => 'Frequently asked questions', 'quality-inspection' => 'Quality & inspection',
    'certificates-documents' => 'Certificates & documents',
    'pumps-valves-industrial-equipment' => 'Pumps, valves & industrial equipment',
];
// Published visitor routes; independent of the SEO sitemap file.
$routes = [
    'company/about.php',
    'company/facilities-machinery.php',
    'company/part-development.php',
    'industries/agricultural-equipment.php',
    'industries/automotive.php',
    'industries/pumps-valves-industrial-equipment.php',
    'processes/forging.php',
    'processes/investment-casting.php',
    'processes/machining.php',
    'processes/sand-casting.php',
    'products/boiler-parts.php',
    'products/camlock-couplings.php',
    'products/fabricated-parts.php',
    'products/forged-flanges.php',
    'products/forged-rings-bushes-washers.php',
    'products/hydrant-valves.php',
    'products/machined-parts.php',
    'products/pump-casting-parts.php',
    'products/valve-casting-parts.php',
    'quality/certificates-documents.php',
    'quality/quality-inspection.php',
    'resources/case-studies.php',
    'resources/drawing-submission-guide.php',
    'resources/faq.php',
    'resources/part-development-guide.php',
    'company/join-us.php',
    'company/corporate-responsibility.php',
    'company/company-history.php',
    'company/local-community.php',
    'quality/factory-audits.php',
    'products/category.php?type=agriculture',
    'products/category.php?type=automobile',
    'products/category.php?type=defence',
    'products/category.php?type=equipment-spares',
    'products/category.php?type=industrial-valves',
    'products/category.php?type=hydraulics',
    'products/category.php?type=oil-gas',
];
foreach ($routes as $url) {
    if (!str_contains($url, '/')) continue;
    [$path, $category] = array_pad(explode('?type=', $url, 2), 2, '');
    if (isset($productCategories[$category])) {
        $groups['Product categories'][$url] = $productCategories[$category][0];
        continue;
    }
    $slug = basename($path, '.php');
    $groupName = $sections[dirname($path)] ?? null;
    if ($groupName === null) continue;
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
      <p>Explore our company, manufacturing capabilities, products, quality systems and buyer resources.</p>
      <style>.site-directory{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0;border-top:1px solid #24241f;border-left:1px solid #24241f;margin:32px 0}.site-directory nav{min-width:0;padding:28px;border:0;border-right:1px solid #24241f;border-bottom:1px solid #24241f}.site-directory nav h2{font-family:var(--display);text-transform:uppercase;font-size:28px;margin:0 0 16px}.site-directory nav a{display:block;padding:7px 0;overflow-wrap:anywhere}.site-directory nav a:hover{color:#a54d00}@media(max-width:900px){.site-directory{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.site-directory{grid-template-columns:1fr}}</style>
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
