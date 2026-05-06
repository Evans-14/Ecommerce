<?php
session_start();
require 'config/db_connect.php';

if (empty($_SESSION['cart']) || !isset($_POST['name'])) {
    header("Location: index.php");
    exit;
}

// 1. Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// 2. Insert order into database
try {
    $pdo->beginTransaction();
    
    // Insert into 'orders'
    $stmt = $pdo->prepare("INSERT INTO orders (total_amount) VALUES (?)");
    $stmt->execute([$total]);
    $order_id = $pdo->lastInsertId();
    
    // Insert each item into 'order_items'
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");
    
    foreach ($_SESSION['cart'] as $product_id => $item) {
        $stmt->execute([
            $order_id,
            $product_id,
            $item['quantity'],
            $item['price']
        ]);
    }
    
    $pdo->commit();
    
    // Clear cart
    unset($_SESSION['cart']);
    
    // Redirect to success page (you can create this)
    header("Location: order_success.php?order_id=$order_id");
    exit;
    
} catch (Exception $e) {
    $pdo->rollBack();
    die("Order failed: " . $e->getMessage());
}
?>