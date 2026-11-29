<nav class="hc-nav" aria-label="Main navigation">
  <ul class="hc-nav__l">
    <?php foreach (['categories' => 'Categories', 'catalog' => 'All gear'] as $route => $label): ?>
      <li><a href="/<?= $route ?>.php" <?= $currentPage === $route ? 'aria-current="page"' : '' ?>><?= $label ?></a></li>
    <?php endforeach; ?>
    <li><a href="/#pelit">Our Picks</a></li>
    <li><a href="/#kauppa">Buying guide</a></li>
  </ul>
  <div class="hc-nav__cta"><a class="hc-btn-k" href="/cart.php" <?= $currentPage === 'cart' ? 'aria-current="page"' : '' ?>><span>Cart<?= empty($_SESSION['cart']) ? '' : ' (' . array_sum($_SESSION['cart']) . ')' ?></span></a></div>
</nav>
