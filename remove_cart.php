<?php
session_start();

if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$product_id = (int)$_GET['id'];

// Remove item if it exists
if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
}

header("Location: cart.php");
exit;
?>