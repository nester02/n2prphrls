<?php
$categories = require __DIR__ . '/../../data/categories.php';
$firstCategory = array_key_first($categories);
?>
<section class="hc-paper hc-koke" id="kokeile">
  <div class="hc-koke__in">
    <div class="hc-koke__head">
      <h2 class="hc-h2 hc-koke__h">Shop by category</h2>
      <div class="hc-koke__nav">
        <button class="hc-koke__btn" type="button" data-rail-prev aria-label="Previous category"><i class="hc-icm hc-koke__ar hc-koke__ar--u" style="--ic:url('/assets/icons/arrow-right.svg?v=2')" aria-hidden="true"></i></button>
        <button class="hc-koke__btn" type="button" data-rail-next aria-label="Next category"><i class="hc-icm hc-koke__ar hc-koke__ar--d" style="--ic:url('/assets/icons/arrow-right.svg?v=2')" aria-hidden="true"></i></button>
      </div>
    </div>
    <div class="hc-stage__media hc-category-preview">
      <?php foreach ($categories as $key => $category): ?>
        <a href="/catalog.php?category=<?= h($key) ?>" data-category-panel="<?= h($key) ?>" aria-label="Shop <?= h($category['name']) ?>" <?= $key === $firstCategory ? '' : 'hidden' ?>>
          <img src="/assets/images/categories/<?= h($key) ?>.webp" alt="" loading="lazy">
          <span class="hc-category-preview__cta"><span class="hc-btn-k"><span>Shop <?= h($category['name']) ?></span></span></span>
        </a>
      <?php endforeach; ?>
    </div>
    <ul class="hc-rail" data-category-list>
      <?php foreach ($categories as $key => $category): ?>
        <li><a class="hc-rail__b<?= $key === $firstCategory ? ' is-on' : '' ?>" href="/catalog.php?category=<?= h($key) ?>" data-category="<?= h($key) ?>" <?= $key === $firstCategory ? 'aria-current="true"' : '' ?>>
          <span class="hc-rail__th"><img src="/assets/images/categories/<?= h($key) ?>.webp" alt="" loading="lazy"></span>
          <span class="hc-rail__t"><span class="hc-rail__n"><?= h($category['name']) ?></span><span class="hc-sm hc-rail__k"><?= h($category['description']) ?></span></span>
        </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
