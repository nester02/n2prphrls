<section class="hc-sec hc-strip" id="pelit">
  <div class="hc-strip__head">
    <p class="hc-cap hc-strip__kick">The gear shelf</p>
    <h2 class="hc-h2 hc-strip__h">Our Picks</h2>
    <div class="hc-strip__aside">
      <div class="hc-strip__nav">
        <button class="hc-strip__btn" type="button" data-strip-prev aria-label="Previous products"><i class="hc-icm hc-strip__ar hc-strip__ar--l" style="--ic:url('/assets/icons/arrow-right.svg?v=2')" aria-hidden="true"></i></button>
        <button class="hc-strip__btn" type="button" data-strip-next aria-label="Next products"><i class="hc-icm hc-strip__ar" style="--ic:url('/assets/icons/arrow-right.svg?v=2')" aria-hidden="true"></i></button>
      </div>
      <p class="hc-sm hc-soft">Six tried-and-tested favourites.</p>
    </div>
  </div>
  <ul class="hc-strip__l" data-strip>
    <?php foreach ($products as $id => $product): ?>
      <?php if (!$product['featured']) continue; ?>
      <?php require __DIR__ . '/product-card.php'; ?>
    <?php endforeach; ?>
  </ul>
</section>
