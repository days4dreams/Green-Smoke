<?php
/**
 * Everything from <!DOCTYPE> to the opening <body>, plus the site header.
 *
 * Set these in the page BEFORE including this file:
 *   $title        Page title, e.g. "Contact" (the site name is added automatically)
 *   $description  One or two sentences for Google and social media (aim for 150 characters)
 *   $ogImage      Optional. Image for social media shares, e.g. "/images/my-image.jpg"
 *   $ogType       Optional. "article" for Journal posts; otherwise "website"
 *   $schemaExtra  Optional. Extra details for Google about this page (an array, see journal-article.php)
 *   $wfPage       Optional. Webflow page ID, needed by the Webflow animations for now
 */
require_once __DIR__ . '/config.php';

$fullTitle = (isset($title) && $title !== '') ? $title . ' | ' . $site['name'] : $site['name'];
$description = $description ?? '';
$canonical = $site['url'] . (current_path() === '/' ? '/' : current_path());
$shareImage = $site['url'] . ($ogImage ?? $site['default_image']);

// Business details for Google ("structured data"), on every page. Google uses
// these for local search and the business panel. Everything comes from
// includes/config.php, so update the details there.
$business = [
    '@type'       => 'ProfessionalService',
    '@id'         => $site['url'] . '/#business',
    'name'        => $site['name'],
    'description' => 'Websites, branding, print and digital design for small businesses, from your own handy designer in Ponteland, Northumberland.',
    'url'         => $site['url'] . '/',
    'logo'        => $site['url'] . '/images/webclip.png',
    'image'       => $site['url'] . $site['default_image'],
    'email'       => $site['email'],
    'priceRange'  => '£45 an hour',
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => $site['address'][0],
        'addressLocality' => $site['address'][2],
        'addressRegion'   => $site['address'][3],
        'postalCode'      => $site['address'][4],
        'addressCountry'  => 'GB',
    ],
    'areaServed'  => array_map(fn($place) => ['@type' => 'Place', 'name' => $place], $site['area_served']),
    'founder'     => ['@type' => 'Person', 'name' => 'Lauren Young', 'jobTitle' => 'Designer and developer'],
    'sameAs'      => array_values(array_filter($site['social'], fn($key) => $key !== 'google_review', ARRAY_FILTER_USE_KEY)),
];
if (!empty($site['opening_hours'])) {
    $business['openingHours'] = $site['opening_hours'];
}
$schema = ['@context' => 'https://schema.org', '@graph' => array_merge([$business], $schemaExtra ?? [])];
?>
<!DOCTYPE html>
<html lang="en-GB"<?php if (!empty($wfPage)): ?> data-wf-page="<?= e($wfPage) ?>" data-wf-site="663f659b3bb82a36e38d26f1"<?php endif; ?>>
<head>
  <meta charset="utf-8">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
  <meta property="og:site_name" content="<?= e($site['name']) ?>">
  <meta property="og:title" content="<?= e($fullTitle) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($shareImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($fullTitle) ?>">
  <meta name="twitter:description" content="<?= e($description) ?>">
  <meta name="twitter:image" content="<?= e($shareImage) ?>">
  <link href="/css/webflow.css?v=<?= filemtime(__DIR__ . '/../css/webflow.css') ?>" rel="stylesheet" type="text/css">
  <link href="/css/style.css?v=<?= filemtime(__DIR__ . '/../css/style.css') ?>" rel="stylesheet" type="text/css">
  <script>!function(o,c){var n=c.documentElement,t=" w-mod-";n.className+=t+"js",("ontouchstart"in o||o.DocumentTouch&&c instanceof DocumentTouch)&&(n.className+=t+"touch")}(window,document);</script>
  <link href="/images/favicon.ico" rel="shortcut icon" type="image/x-icon">
  <link href="/images/webclip.png" rel="apple-touch-icon">
  <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?></script>
</head>
<body>
<?php include __DIR__ . '/header.php'; ?>
