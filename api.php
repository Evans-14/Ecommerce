<?php
session_start();
include 'db.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); // Allow frontend access
header("Access-Control-Allow-Methods: GET, POST"); // Allowed methods

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'getProducts':
        getProducts($conn);
        break;
    case 'addToCart':
        addToCart();
        break;
    case 'removeFromCart':
        removeFromCart();
        break;
    case 'getCart':
        getCart();
        break;
    case 'checkout':
        checkout($conn);
        break;
    default:
        echo json_encode(["error" => "Invalid or missing action."]);
}

// === FUNCTION DEFINITIONS ===

function getProducts($conn) {
    $result = $conn->query("SELECT * FROM products");
    if (!$result) {
        echo json_encode(["error" => $conn->error]);
        return;
    }
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    echo json_encode($products);
}

function addToCart() {
    $data = json_decode(file_get_contents("php://input"), true);
    $productId = $data['id'] ?? null;
    $quantity = $data['quantity'] ?? 1;

    if (!$productId) {
        echo json_encode(["error" => "Missing product ID"]);
        return;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;

    echo json_encode([
        "success" => true,
        "cart" => $_SESSION['cart'],
        "totalItems" => array_sum($_SESSION['cart'])
    ]);
}

function removeFromCart() {
    $data = json_decode(file_get_contents("php://input"), true);
    $productId = $data['id'] ?? null;

    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        echo json_encode([
            "success" => true,
            "cart" => $_SESSION['cart'] ?? [],
            "totalItems" => array_sum($_SESSION['cart'] ?? [])
        ]);
    } else {
        echo json_encode(["error" => "Product not found in cart"]);
    }
}

function getCart() {
    echo json_encode([
        "cart" => $_SESSION['cart'] ?? [],
        "totalItems" => array_sum($_SESSION['cart'] ?? [])
    ]);
}

function checkout($conn) {
    $data = json_decode(file_get_contents("php://input"), true);
    $cart = $data['cart'] ?? [];
    
    if (empty($cart)) {
        echo json_encode(["error" => "Cart is empty"]);
        return;
    }

    // Start transaction
    $conn->begin_transaction();
    
    try {
        // 1. Create order
        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = $conn->query("SELECT price FROM products WHERE id = $productId")->fetch_assoc();
            $total += $product['price'] * $quantity;
        }
        
        $conn->query("INSERT INTO orders (total_amount) VALUES ($total)");
        $orderId = $conn->insert_id;
        
        // 2. Add order items
        foreach ($cart as $productId => $quantity) {
            $product = $conn->query("SELECT price FROM products WHERE id = $productId")->fetch_assoc();
            $price = $product['price'];
            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) 
                         VALUES ($orderId, $productId, $quantity, $price)");
        }
        
        $conn->commit();
        $_SESSION['cart'] = [];
        echo json_encode(["success" => true, "orderId" => $orderId]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "Checkout failed: " . $e->getMessage()]);
    }
}
?>