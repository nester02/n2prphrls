<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?> · n2prphrls</title>
<link rel="icon" href="/assets/favicon/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/assets/favicon/favicon-16x16.png">
<link rel="apple-touch-icon" href="/assets/favicon/apple-touch-icon.png">
<link rel="manifest" href="/assets/favicon/site.webmanifest">
<script src="/assets/js/store.js" defer></script>
<link rel="preload" href="/assets/fonts/technor-900.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/synonym-600.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($currentPage === 'index'): ?>
<link rel="preload" as="image" href="/assets/images/hero-object-640.webp" fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="/assets/css/core.css?v=5">
<link rel="stylesheet" href="/assets/css/parts.css?v=10">
<?php if (in_array($currentPage, ['index', 'catalog'], true)): ?>
<script src="/assets/js/reveal.js" defer></script>
<?php endif; ?>
<?php if ($currentPage === 'index'): ?>
<script src="/assets/js/home-motion.js?v=4" defer></script>
<script src="/assets/js/categories.js" defer></script>
<script src="/assets/js/pelit.js" defer></script>
<link rel="stylesheet" href="/assets/css/p-home.css?v=13">
<?php endif; ?>
<?php if (isset($pageStylesheet)): ?>
<link rel="stylesheet" href="/assets/css/<?= h($pageStylesheet) ?>.css">
<?php endif; ?>
<?php if ($currentPage === 'catalog'): ?>
<script src="/assets/js/contact.js" defer></script>
<?php endif; ?>
<?php if ($currentPage === 'ajoitusikkuna'): ?>
<script src="/assets/js/kokeile.js?v=2" defer></script>
<?php endif; ?>
<script src="/assets/js/hc-header.js" defer></script>
