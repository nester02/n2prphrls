<?php
require_once __DIR__ . '/../app/session.php';
require_once __DIR__ . '/../app/cart.php';
startShopSession();
$products = require __DIR__ . '/../data/products.php';
$summary = cartSummary($products, $_SESSION['cart']);
require __DIR__ . '/../app/validation.php';
$fields = [
    'name' => ['label' => 'Full name', 'type' => 'text', 'auto' => 'name'],
    'phone' => ['label' => 'Phone number', 'type' => 'tel', 'auto' => 'tel'],
    'email' => ['label' => 'Email address', 'type' => 'email', 'auto' => 'email'],
    'address' => ['label' => 'Delivery address', 'type' => 'text', 'auto' => 'street-address'],
    'comment' => ['label' => 'Order notes (optional)', 'type' => 'textarea'],
];
$receipt = isset($_GET['success']) ? ($_SESSION['receipt'] ?? null) : null;
if (!$receipt && !$summary['count']) { redirectTo('cart.php'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$summary['count']) { redirectTo('cart.php'); }
    $values = array_combine(array_keys($fields), array_map('postText', array_keys($fields)));
    $errors = validateFields($fields, $values);
    if (!$errors) {
        $_SESSION['receipt'] = ['currency' => 'USD', 'total' => $summary['total'], 'count' => $summary['count']];
        $_SESSION['cart'] = [];
        redirectTo('checkout.php?success=1');
    }
}
$pageTitle = 'Checkout';
$currentPage = 'checkout';
require __DIR__ . '/partials/header.php';
?>
<main id="sisalto">


<?php if ($receipt): ?><h1>Order confirmed</h1><p>Your demo order has been placed. Items: <?= $receipt['count'] ?>. Total: <?= price($receipt['total'], $receipt['currency'] ?? 'UAH') ?>.</p><a href="catalog.php">Browse the catalog</a>
<?php else: ?><h1>Checkout</h1><form method="post" action="checkout.php">
<?php require __DIR__ . '/partials/fields.php'; ?><button>Place order</button></form>
<aside><h2>Your order</h2><?php foreach ($summary['lines'] as $line): ?>
<p><?= h($line['product']['name']) ?> · <?= h($line['product']['color']) ?> × <?= $line['quantity'] ?> <strong><?= price($line['subtotal']) ?></strong></p><?php endforeach; ?>
<p>Total <strong><?= price($summary['total']) ?></strong></p><a href="cart.php">Edit cart</a></aside><?php endif; ?></main>
<?php require __DIR__ . '/partials/footer.php'; ?>
