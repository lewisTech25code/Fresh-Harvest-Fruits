<?php
require_once "includes/db.php";
require_once "includes/csrf.php";

$conn = db_connect();

// Must be logged in to have a cart tied to an account
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = 'shop.php';
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header("Location: shop.php");
    exit;
}

$user_id    = $_SESSION['user']['id'];
$product_id = intval($_POST['product_id'] ?? 0);
$quantity   = max(1, intval($_POST['quantity'] ?? 1));

if ($product_id > 0) {

    // Confirm the product exists before inserting
    $stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_fetch_assoc($result)) {

        // If it's already in the cart, add to the existing quantity instead of duplicating the row
        $stmt = mysqli_prepare($conn,
            "INSERT INTO cart_items (user_id, product_id, quantity)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
        );
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $product_id, $quantity);
        mysqli_stmt_execute($stmt);

        $_SESSION['cart_message'] = "Added to cart.";

    } else {
        $_SESSION['cart_message'] = "That product no longer exists.";
    }
}

header("Location: shop.php");
exit;