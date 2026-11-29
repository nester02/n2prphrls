<?php
require_once __DIR__ . '/../app/session.php';
startShopSession();
$products = require __DIR__ . '/../data/products.php';
$categories = require __DIR__ . '/../data/categories.php';
$category = $_GET['category'] ?? null;
$filtered = is_string($category) && isset($categories[$category]);
if ($filtered) {
    $products = array_filter($products, static fn ($product) => $product['category_id'] === $category);
}
require __DIR__ . '/../app/validation.php';
$fields = [
    'name' => ['label' => 'Your name', 'type' => 'text', 'auto' => 'name'],
    'email' => ['label' => 'Email address', 'type' => 'email', 'auto' => 'email'],
    'message' => ['label' => 'Message', 'type' => 'textarea'],
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = array_combine(array_keys($fields), array_map('postText', array_keys($fields)));
    $errors = validateFields($fields, $values);
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        http_response_code($errors ? 422 : 200);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['sent' => !$errors, 'errors' => $errors]);
        exit;
    }
    if (!$errors) {
        $_SESSION['contactSent'] = true;
        redirectTo('/catalog.php#contact');
    }
}
$sent = $_SESSION['contactSent'] ?? false;
unset($_SESSION['contactSent']);
$pageTitle = $filtered ? $categories[$category]['name'] : 'Catalog';
$currentPage = 'catalog';
$pageStylesheet = 'p-store';
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto" class="hc-sec hc-wrap store-page">

<div class="store-catalog-head">
  <div>
    <h1><?= h($pageTitle) ?></h1>
    <span><?= count($products) ?> <?= count($products) === 1 ? 'model' : 'models' ?></span>
  </div>
  <form class="hc-field" method="get" action="/catalog.php">
    <label for="catalog-category">Category</label>
    <select id="catalog-category" name="category">
      <option value="" <?= !$filtered ? 'selected' : '' ?>>All categories</option>
      <?php foreach ($categories as $key => $entry): ?>
        <option value="<?= h($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= h($entry['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="hc-btn" type="submit">Apply</button>
  </form>
</div>
<ul class="store-grid">
<?php foreach ($products as $id => $product) { require __DIR__ . '/partials/product-card.php'; } ?>
</ul>
<?php require __DIR__ . '/partials/contact-form.php'; ?>
</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
