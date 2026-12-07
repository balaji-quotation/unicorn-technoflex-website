<?php
// Use the same published URLs for the visitor sitemap and the site search.
preg_match_all('~<loc>https://unicorntechnoflex\.com/([^<]*)</loc>~', file_get_contents(__DIR__ . '/../sitemap.xml'), $matches);
return array_unique($matches[1]);
