<?php
require_once "includes/db.php";
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$conn = db_connect();
$cart = $_SESSION['cart'] ?? [];
$cart_items = [];
$total = 0;
if (!empty($cart)) {
    $product_ids = implode(',', array_map('intval', array_keys($cart)));
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($product_ids)");
    while ($product = mysqli_fetch_assoc($result)) {
        $quantity = $cart[$product['id']];
        $product['quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;
        $total += $product['subtotal'];
        $cart_items[] = $product;
    }
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {
    $fullname = escape($_POST['fullname'] ?? '');
    $address = escape($_POST['address'] ?? '');
    $phone = escape($_POST['phone'] ?? '');
    $payment = escape($_POST['payment'] ?? 'Credit Card');

    if (!$fullname || !$address || !$phone) {
        $message = 'Please fill in all required fields.';
    } else {
        $order_number = 'FH' . time() . rand(100, 999);
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, order_number, total_amount, status, shipping_address) VALUES (?, ?, ?, 'pending', ?)");
        $user_id = $_SESSION['user']['id'];
        mysqli_stmt_bind_param($stmt, 'isds', $user_id, $order_number, $total, $address);
        mysqli_stmt_execute($stmt);
        $order_id = mysqli_insert_id($conn);
        foreach ($cart_items as $item) {
            $item_stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($item_stmt, 'iiid', $order_id, $item['id'], $item['quantity'], $item['price']);
            mysqli_stmt_execute($item_stmt);
        }
        $_SESSION['cart'] = [];
        header('Location: orders.php');
        exit;
    }
}
include "includes/header.php";
include "includes/navbar.php";
?>

<main>
    <section>
        <div class="container section-title">
            <span>Checkout</span>
            <h2>Complete your order</h2>
        </div>
        <?php if (empty($cart_items)): ?>
            <div class="card card-vertical">
                <h3>Your cart is empty.</h3>
                <p>Please add products to your cart before checking out.</p>
                <a class="btn" href="shop.php">Browse Products</a>
            </div>
        <?php else: ?>
            <?php if ($message): ?>
                <div class="card" style="border-left: 4px solid #ff9800; margin-bottom: 1.5rem;"><p><?php echo escape($message); ?></p></div>
            <?php endif; ?>
            <div class="grid grid-2">
                <div class="card card-vertical">
                    <h3>Billing & Shipping</h3>
                    <form action="checkout.php" method="post" class="form-field">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Full name" required>
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="Street address" required>
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" placeholder="Phone number" required>
                        <label for="payment">Payment Method</label>
                        <select id="payment" name="payment">
                            <option>Credit Card</option>
                            <option>Mobile Payment</option>
                            <option>Cash on Delivery</option>
                        </select>
                        <button class="btn" type="submit">Place Order</button>
                    </form>
                </div>
                <div class="card card-vertical">
                    <h3>Order Summary</h3>
                    <?php foreach ($cart_items as $item): ?>
                        <p><?php echo escape($item['name']); ?> x<?php echo escape($item['quantity']); ?> ? $<?php echo number_format($item['subtotal'], 2); ?></p>
                    <?php endforeach; ?>
                    <hr>
                    <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>
                    <p>Shipping: Free</p>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include "includes/footer.php"; ?>