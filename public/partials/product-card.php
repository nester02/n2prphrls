<li class="hc-card" id="product-<?= h($id) ?>">
  <a class="hc-card__a" href="/product.php?id=<?= h($id) ?>">
    <span class="hc-card__img"><img src="<?= h($product['image'] ?? '/assets/images/categories/' . $product['category_id'] . '.webp') ?>" width="512" height="512" loading="lazy" alt="<?= isset($product['image']) ? h($product['name'] . ', ' . $product['color']) : '' ?>"></span>
    <span class="hc-tag hc-tag--sm hc-card__tag"><?= h($product['category'] ?? $categories[$product['category_id']]['name']) ?></span>
    <span class="hc-card__t">
      <span class="hc-card__n"><?= h($product['name']) ?></span>
      <span class="hc-card__more">
        <?php foreach ($product['features'] ?? [$product['description'], $product['color']] as $feature): ?>
          <span class="hc-card__f"><i class="hc-card__check" aria-hidden="true">✓</i><?= h($feature) ?></span>
        <?php endforeach; ?>
        <strong class="hc-card__price"><?= price($product['price']) ?></strong>
      </span>
    </span>
  </a>
  <?php require __DIR__ . '/add-to-cart.php'; ?>
</li>
