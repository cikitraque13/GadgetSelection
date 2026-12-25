<?php

ob_start();
require $view;
$content = ob_get_clean();

$templateName = (string)($template ?? '');
$seo = is_array($seo ?? null) ? $seo : [];
$jsonLd = is_array($jsonLd ?? null) ? $jsonLd : [];

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title><?= htmlspecialchars((string)($seo['title'] ?? 'GadgetSelection'), ENT_QUOTES, 'UTF-8') ?></title>
<meta name="description" content="<?= htmlspecialchars((string)($seo['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
<?php if (($seo['canonical'] ?? null) !== null): ?>
<link rel="canonical" href="<?= htmlspecialchars((string)$seo['canonical'], ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>
<meta name="robots" content="<?= htmlspecialchars((string)($seo['robots'] ?? 'index,follow'), ENT_QUOTES, 'UTF-8') ?>">
    <!-- GadgetSelection favicon -->
    <link rel="icon" href="/public/assets/favicons/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="/public/assets/favicons/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/public/assets/favicons/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/public/apple-touch-icon.png">
    <link rel="manifest" href="/public/site.webmanifest">
    <meta name="theme-color" content="#07120f">

    <!-- Google Analytics 4: Consent Mode defaults must run before the Google tag. -->
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
        'analytics_storage': 'denied',
        'ad_storage': 'denied',
        'ad_user_data': 'denied',
        'ad_personalization': 'denied',
        'wait_for_update': 500
    });
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-F9MMB1QKDH"></script>
    <script>
    gtag('js', new Date());
    gtag('config', 'G-F9MMB1QKDH');
    </script>
    <script defer src="<?= htmlspecialchars(SeoSupport::assetUrl('/public/assets/analytics.js'), ENT_QUOTES, 'UTF-8') ?>"></script>
    <script defer src="<?= htmlspecialchars(SeoSupport::assetUrl('/public/assets/pwa.js'), ENT_QUOTES, 'UTF-8') ?>"></script>

<?php if ($templateName === 'pages/home/home'): ?>
<link rel="preload" as="image" href="/public/assets/images/carousel/dolor-ergonomia.webp" fetchpriority="high">
<?php endif; ?>

<?= SeoSupport::stylesheetTags($templateName) ?>
<?= JsonLd::renderScripts($jsonLd) ?>
</head>

<body>

<?php require __DIR__ . '/../blocks/header.php'; ?>

<main>

<?= $content ?>

</main>

<?php require __DIR__ . '/../blocks/footer.php'; ?>
<?php require __DIR__ . '/../blocks/cookie-consent.php'; ?>

</body>

</html>
