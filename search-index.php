<?php
// Index public catalogue routes only. No request value selects a file to include.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
require_once __DIR__ . '/common/product-categories.php';

function searchText(string $html): string
{
    $text = html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text));
}

function publicPage(string $file, string $type): array
{
    global $productCategories, $categoryDetails, $productFamilies;
    $_GET = ['type' => $type];
    $_POST = [];
    ob_start();
    require __DIR__ . '/' . $file;
    $html = ob_get_clean();
    preg_match('~<main\b[^>]*>(.*?)</main>~is', $html, $body);
    preg_match('~<h1\b[^>]*>(.*?)</h1>~is', $body[1] ?? '', $heading);
    return [searchText($heading[1] ?? $title), $description, $body[1] ?? ''];
}

$entries = [];
$catalogues = require __DIR__ . '/common/category-catalogues.php';
preg_match_all('~<loc>https://unicorntechnoflex\.com/([^<]*)</loc>~', file_get_contents(__DIR__ . '/sitemap.xml'), $routes);
foreach (array_unique($routes[1]) as $route) {
    $route = $route ?: 'index.php';
    [$file, $type] = array_pad(explode('?type=', $route, 2), 2, '');
    if (!preg_match('~^(?:(?:company|products|industries|processes|quality|resources)/[a-z0-9-]+|index|contact|request-quote)\.php$~D', $file)
        || !is_file(__DIR__ . '/' . $file)) {
        continue;
    }
    if ($file === 'products/category.php' && !isset($catalogues[$type])) continue;
    [$heading, $summary, $html] = publicPage($file, $type);
    $section = str_contains($file, '/') ? ucfirst(dirname($file)) : 'Unicorn Technoflex';
    $pageName = $productCategories[$type][0] ?? $heading;
    $entries[] = [$pageName, $route, $section, $summary, searchText($html)];
    if (isset($catalogues[$type])) {
        foreach ($catalogues[$type]['parts'] as $i => $part) {
            $entries[] = [$part, $route . '#part-' . ($i + 1), 'Product gallery', $productCategories[$type][0], ''];
        }
    }
    if ($file === 'resources/faq.php') {
        preg_match_all('~<details class="faq-item"><summary>(.*?)</summary>(.*?)</details>~is', $html, $questions, PREG_SET_ORDER);
        foreach ($questions as $i => $item) {
            $entries[] = [searchText($item[1]), $route . '#question-' . ($i + 1), 'FAQ', searchText($item[2]), ''];
        }
    }
}
foreach (require __DIR__ . '/common/manufacturing-capabilities.php' as [$name, $capacity, $url, $description]) {
    if (str_contains($url, '#')) {
        $entries[] = [$name, $url, 'Processes', $capacity . ' MT/month · ' . $description, ''];
    }
}
echo json_encode($entries, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
