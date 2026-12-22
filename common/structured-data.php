<?php
$publisherId = $siteUrl . '/#organization';
$websiteId = $siteUrl . '/#website';
$graph = [[
    '@type' => 'WebSite', '@id' => $websiteId, 'url' => $siteUrl . '/',
    'name' => 'Unicorn Technoflex', 'publisher' => ['@id' => $publisherId],
]];
$pageType = match ($canonicalPath) {
    'company/about.php' => 'AboutPage',
    'contact.php' => 'ContactPage',
    'sitemap.php' => 'CollectionPage',
    default => str_starts_with($canonicalPath, 'products/category.php?') ? 'CollectionPage' : 'WebPage',
};
$pageSchema = [
    '@type' => $pageType, '@id' => $pageUrl . '#webpage', 'url' => $pageUrl,
    'name' => $title, 'description' => $description, 'inLanguage' => 'en-IN',
    'isPartOf' => ['@id' => $websiteId],
];
    $graph[] = [
        '@type' => 'Organization', '@id' => $publisherId, 'name' => 'Unicorn Technoflex',
        'url' => $siteUrl . '/', 'logo' => $siteUrl . '/assets/img/unicornlogo.png',
        'foundingDate' => '2012', 'email' => 'kishan@unicorntechnoflex.com', 'telephone' => '+919727201111',
        'address' => [
            '@type' => 'PostalAddress', 'streetAddress' => 'Plot No. 74, 75, Rolex Industrial Park, NH 27, Bhojpara',
            'addressLocality' => 'Gondal', 'addressRegion' => 'Gujarat', 'postalCode' => '360311', 'addressCountry' => 'IN',
        ],
        'sameAs' => ['https://www.facebook.com/unicorntechnoflex', 'https://www.linkedin.com/in/unicorntechnoflex/'],
        'knowsAbout' => ['Investment casting', 'Sand casting', 'Shell moulding', 'No-bake casting',
            'Forging', 'CNC machining', 'VMC machining', 'HMC machining', 'Dimensional inspection'],
    ];
if ($canonicalPath === '' || $canonicalPath === 'index.php') {
    $pageSchema['about'] = ['@id' => $publisherId];
} else {
    $pageSchema['breadcrumb'] = ['@id' => $pageUrl . '#breadcrumb'];
    $graph[] = [
        '@type' => 'BreadcrumbList', '@id' => $pageUrl . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $siteUrl . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => explode(' | ', $title)[0], 'item' => $pageUrl],
        ],
    ];
}
$pageSchema['publisher'] = ['@id' => $publisherId];
if (isset($previewImage) && $previewImage !== 'assets/img/unicornlogo.png'
    && is_file(dirname(__DIR__) . '/' . $previewImage)) {
    $imageId = $pageUrl . '#primaryimage';
    $imageSchema = [
        '@type' => 'ImageObject', '@id' => $imageId,
        'url' => $siteUrl . '/' . $previewImage,
        'contentUrl' => $siteUrl . '/' . $previewImage,
    ];
    if (!empty($previewSize[0]) && !empty($previewSize[1])) {
        $imageSchema['width'] = (int) $previewSize[0];
        $imageSchema['height'] = (int) $previewSize[1];
    }
    $graph[] = $imageSchema;
    $pageSchema['primaryImageOfPage'] = ['@id' => $imageId];
}
$services = [
    'processes/investment-casting.php' => 'Investment Casting',
    'processes/sand-casting.php' => 'Sand Casting',
    'processes/shell-moulding.php' => 'Shell Moulding Casting',
    'processes/no-bake-casting.php' => 'No-Bake Casting',
    'processes/forging.php' => 'Forging',
    'processes/machining.php' => 'Precision CNC, VMC and HMC Machining',
];
$products = [
    'products/forged-rings-bushes-washers.php', 'products/boiler-parts.php',
    'products/camlock-couplings.php', 'products/fabricated-parts.php',
    'products/forged-flanges.php', 'products/hydrant-valves.php',
    'products/machined-parts.php', 'products/pump-casting-parts.php',
    'products/valve-casting-parts.php',
];
if (isset($services[$canonicalPath])) {
    $entityId = $pageUrl . '#service';
    $graph[] = [
        '@type' => 'Service', '@id' => $entityId, 'url' => $pageUrl,
        'name' => $services[$canonicalPath], 'serviceType' => $services[$canonicalPath],
        'description' => $description, 'provider' => ['@id' => $publisherId],
    ];
    $pageSchema['mainEntity'] = ['@id' => $entityId];
} elseif (in_array($canonicalPath, $products, true) && !empty($productName)) {
    $entityId = $pageUrl . '#product';
    $productSchema = [
        '@type' => 'Product', '@id' => $entityId, 'url' => $pageUrl,
        'name' => $productName, 'description' => $description,
        'manufacturer' => ['@id' => $publisherId],
    ];
    if (isset($imageId)) {
        $productSchema['image'] = ['@id' => $imageId];
    }
    $graph[] = $productSchema;
    $pageSchema['mainEntity'] = ['@id' => $entityId];
}
$graph[] = $pageSchema;
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
