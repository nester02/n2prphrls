<?php
function cartSummary(array $products, array $cart): array
{
    $lines = [];
    $count = 0;
    $total = 0;
    foreach ($cart as $id => $quantity) {
        if (!isset($products[$id]) || !is_int($quantity) || $quantity < 1) {
            continue;
        }
        $subtotal = $products[$id]['price'] * $quantity;
        $lines[$id] = ['product' => $products[$id], 'quantity' => $quantity, 'subtotal' => $subtotal];
        $count += $quantity;
        $total += $subtotal;
    }
    return compact('lines', 'count', 'total');
}
