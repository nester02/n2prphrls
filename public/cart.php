<?php
require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/cart.php';
startShopSession();
$products = require __DIR__ . '/../data/products.php';
$summary = cartSummary($products, $_SESSION['cart']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = postText('id');
    $action = postText('action');
    $quantity = filter_var(postText('quantity'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
    if (!isset($products[$id])) {
        $_SESSION['notice'] = 'Product not found.';
    } elseif ($action === 'add') {
        $previous = $_SESSION['cart'][$id] ?? 0;
        $_SESSION['cart'][$id] = min(99, $previous + 1);
        $_SESSION['notice'] = $previous >= 99 ? 'The maximum quantity per item is 99.' : 'Item added to your cart.';
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'update' && $quantity !== false && isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = $quantity;
    } else {
        $_SESSION['notice'] = 'Check the item and enter a quantity between 1 and 99.';
    }
    redirectTo('cart.php');
}
$pageTitle = 'Cart';
$currentPage = 'cart';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto">

<h1>Cart</h1>
<?php if ($notice): ?><p role="status"><?= h($notice) ?></p><?php endif; ?>
<?php if (!$summary['count']): ?><p>Your cart is empty.</p><a href="catalog.php">Browse the catalog</a>
<?php else: ?><section aria-label="Items">
<?php foreach ($summary['lines'] as $id => $line): $product = $line['product']; ?>
<article><h2><?= h($product['name']) ?></h2><p><?= h($product['color']) ?> · <?= h($product['description']) ?> · <?= price($product['price']) ?> each</p>
<form action="cart.php" method="post"><input type="hidden" name="id" value="<?= h($id) ?>"><input type="hidden" name="token" value="<?= h($_SESSION['token']) ?>">
<label>Quantity <input type="number" min="1" max="99" name="quantity" value="<?= $line['quantity'] ?>" required></label>
<button name="action" value="update">Update</button><button name="action" value="remove" formnovalidate>Remove</button></form>
<strong><?= price($line['subtotal']) ?></strong></article>
<?php endforeach; ?><a href="catalog.php">Continue shopping</a></section>
<aside><h2>Order summary</h2><p>Items: <?= $summary['count'] ?></p><p>Total <strong><?= price($summary['total']) ?></strong></p><a href="checkout.php">Proceed to checkout</a></aside><?php endif; ?></main>
<?php require __DIR__ . '/partials/footer.php'; ?>
