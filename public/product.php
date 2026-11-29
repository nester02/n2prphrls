<?php
require_once __DIR__ . '/../app/session.php';
startShopSession();
$products = require __DIR__ . '/../data/products.php';
$categories = require __DIR__ . '/../data/categories.php';
$id = $_GET['id'] ?? '';
$product = is_string($id) ? ($products[$id] ?? null) : null;
$currentPage = 'product';
$pageTitle = $product['name'] ?? 'Product not found';
$pageStylesheet = 'p-product';
if (!$product) http_response_code(404);
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto">
  <?php if ($product):
    $categoryKey = $product['category_id'];
    $category = $categories[$categoryKey];
    $categoryUrl = '/catalog.php?category=' . rawurlencode($categoryKey);
    $image = $product['image'] ?? 'assets/images/categories/' . $categoryKey . '.webp';
  ?>
    <section class="hc-hero hc-hero--in hc-hero--mx product-hero" id="alku">
      <div class="hc-wrap hc-hero__in">
        <h1 class="hc-h1 hc-hero__h1"><?= h($pageTitle) ?></h1>
        <p class="hc-hero__h2"><?= h($product['description']) ?></p>
        <div class="hc-hero__tags">
          <span class="hc-drift"><a class="hc-tag hc-tag--cream hc-tag--l2" href="<?= h($categoryUrl) ?>"><?= h($category['name']) ?></a></span>
          <span class="hc-drift hc-drift--2"><a class="hc-tag hc-tag--cream hc-tag--r" href="#arviointi">Technical details</a></span>
        </div>
      </div>
    </section>
    <div class="hc-wrap product-body">
      <section class="product-overview" aria-label="Product and purchase options">
        <figure class="hc-plate hc-plate--fold hc-plate--hv hc-stair__i product-photo">
          <img src="/<?= h($image) ?>" alt="<?= h(isset($product['image']) ? $product['name'] . ', ' . $product['color'] : $category['name'] . ' category illustration') ?>" width="512" height="512">
        </figure>
        <div class="hc-plate hc-plate--fold hc-plate--hv product-panel">
          <div>
            <p class="hc-cap hc-soft"><?= h($category['name']) ?></p>
            <h2 class="hc-h3"><?= h($product['name']) ?></h2>
          </div>
          <dl class="product-options" id="arviointi">
            <div><dt><i class="hc-icm" style="--ic:url('/assets/icons/eye.svg')" aria-hidden="true"></i>Finish</dt><dd><?= h($product['color']) ?></dd></div>
            <div><dt><i class="hc-icm" style="--ic:url('/assets/icons/layers.svg')" aria-hidden="true"></i>Features</dt><dd><?= h(implode(' · ', $product['features'] ?? [$product['description']])) ?></dd></div>
          </dl>
          <div class="product-purchase">
            <strong><?= price($product['price']) ?></strong>
            <?php require __DIR__ . '/partials/add-to-cart.php'; ?>
          </div>
        </div>
      </section>
    </div>
  <?php else: ?>
    <div class="hc-sec hc-wrap"><h1 class="hc-h2">Product not found</h1><a class="hc-btn" href="/catalog.php">Browse the catalog</a></div>
  <?php endif; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
