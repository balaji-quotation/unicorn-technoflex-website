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
if ($canonicalPath === '') {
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
$graph[] = $pageSchema;
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
