<?php
session_start();

$totalItems = 0;
$subtotal   = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $products) {
        $qty   = isset($products['qty']) ? (int)$products['qty'] : 1;
        $price = isset($products['price']) ? (float)$products['price'] : 0;

        $totalItems += $qty;
        $subtotal   += $qty * $price;
    }
}

// JSON response
echo json_encode([
    'items'    => $totalItems,
    'subtotal' => $subtotal
]);