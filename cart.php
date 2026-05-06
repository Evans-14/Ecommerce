<?php
session_start();
require 'config/db_connect.php';

$page_title = "Your Shopping Cart";
include 'header.php'; // We'll create this next

if (empty($_SESSION['cart'])) {
    echo '<div class="empty-cart">
            <h2>Your cart is empty</h2>
            <a href="index.php" class="continue-shopping">Continue Shopping</a>
          </div>';
    include 'footer.php';
    exit;
}

$cart = $_SESSION['cart'];
$total = 0;
?>

<div class="cart-container">
    <h1>Your Shopping Cart</h1>
    
    <div class="cart-items">
        <?php foreach ($cart as $product_id => $item): ?>
        <div class="cart-item">
            <div class="item-info">
                <h3><?= htmlspecialchars($item['name']) ?></h3>
                <p>Price: $<?= number_format($item['price'], 2) ?></p>
            </div>
            <div class="item-quantity">
                <span>Quantity: <?= $item['quantity'] ?></span>
                <a href="remove_item.php?id=<?= $product_id ?>" class="remove-item">Remove</a>
            </div>
            <div class="item-total">
                $<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </div>
        </div>
        <?php 
            $total += $item['price'] * $item['quantity'];
        endforeach; ?>
    </div>
    
    <div class="cart-summary">
        <h3>Order Summary</h3>
        <div class="summary-row">
            <span>Subtotal</span>
            <span>$<?= number_format($total, 2) ?></span>
        </div>
        <div class="summary-row">
            <span>Shipping</span>
            <span>FREE</span>
        </div>
        <div class="summary-row total">
            <span>Total</span>
            <span>$<?= number_format($total, 2) ?></span>
        </div>
        
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        <a href="index.php" class="continue-shopping">Continue Shopping</a>
    </div>
</div>

<?php include 'footer.php'; ?>