<?php require_once __DIR__ . '/format.php'; ?>
<!doctype html>
<html lang="en">
<head><?php require __DIR__ . '/head_assets.php'; ?></head>
<body class="<?= $currentPage === 'index' ? 'is-home' : 'is-inner' ?>">
<a class="hc-skip" href="#sisalto">Skip to content</a>
<header class="hc-top">
  <div class="hc-top__in hc-wrap">
    <a class="hc-logo" href="/" aria-label="n2prphrls home"><img src="/assets/logos/logo-new.webp" width="480" height="160" alt="n2prphrls"></a>
    <input class="hc-burg__in" id="hc-menu" type="checkbox" aria-label="Menu">
    <span class="hc-burg" aria-hidden="true"><b></b><b></b><b></b><b></b></span>
    <?php require __DIR__ . '/navigation.php'; ?>
  </div>
</header>
