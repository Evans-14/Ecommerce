<?php
session_start();
require 'config/db_connect.php';

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>
<body>
    <h1>Checkout</h1>
    <form action="process_order.php" method="POST">
        <h3>Order Total: $<?= number_format($total, 2) ?></h3>
        
        <h4>Shipping Details</h4>
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="address" placeholder="Address" required><br>
        
       
        
        <button type="submit">Place Order</button>
    </form>
</body>
</html>