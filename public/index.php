<?php
require_once __DIR__ . '/../app/session.php';
startShopSession();
$products = require __DIR__ . '/../data/products.php';
$pageTitle = 'Gaming peripherals';
$currentPage = 'index';
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto">
<?php require __DIR__ . '/partials/hero.php'; ?>
<?php require __DIR__ . '/partials/nain.php'; ?>
<?php require __DIR__ . '/partials/pelit.php'; ?>
<?php require __DIR__ . '/partials/kokeile.php'; ?>
<?php require __DIR__ . '/partials/kauppa.php'; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
