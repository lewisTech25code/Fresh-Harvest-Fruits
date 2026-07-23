<?php
require_once "includes/db.php";
require_once "includes/csrf.php";

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit;
}

$conn = db_connect();
$user_id = $_SESSION['user']['id'];

// Pull the cart from the DB, same as cart.php
$cart_items = [];
$total = 0;

$stmt = mysqli_prepare($conn,
    "SELECT ci.quantity, p.id, p.product_name, p.price
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.user_id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart_items)) {

    if (!csrf_verify()) {

        $message = 'Your session expired. Please try again.';

    } else {

        $fullname = trim($_POST['fullname'] ?? '');
        $address  = trim($_POST['address'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $payment  = trim($_POST['payment'] ?? 'Credit Card');

        if (!$fullname || !$address || !$phone) {

            $message = 'Please fill in all required fields.';

        } else {

            // Wrap the order + order_items inserts in a transaction so a
            // failure partway through doesn't leave a half-created order
            mysqli_begin_transaction($conn);

            try {
                $order_number = 'FH' . time() . rand(100, 999);

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO orders (user_id, order_number, total_amount, status, shipping_address, contact_name, contact_phone, payment_method)
                     VALUES (?, ?, ?, 'pending', ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($stmt, 'isdsss', $user_id, $order_number, $total, $address, $fullname, $phone, $payment);
                mysqli_stmt_execute($stmt);
                $order_id = mysqli_insert_id($conn);

                $item_stmt = mysqli_prepare($conn,
                    "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
                );

                foreach ($cart_items as $item) {
                    mysqli_stmt_bind_param($item_stmt, 'iiid', $order_id, $item['id'], $item['quantity'], $item['price']);
                    mysqli_stmt_execute($item_stmt);
                }

                // Clear the DB-backed cart now that the order exists
                $clear_stmt = mysqli_prepare($conn, "DELETE FROM cart_items WHERE user_id = ?");
                mysqli_stmt_bind_param($clear_stmt, 'i', $user_id);
                mysqli_stmt_execute($clear_stmt);

                mysqli_commit($conn);

                header('Location: orders.php');
                exit;

            } catch (mysqli_sql_exception $e) {
                mysqli_rollback($conn);
                $message = 'Something went wrong placing your order. Please try again.';
            }
        }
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
                <div class="card" style="border-left: 4px solid #ff9800; margin-bottom: 1.5rem;"><p><?php echo htmlspecialchars($message); ?></p></div>
            <?php endif; ?>
            <div class="grid grid-2">
                <div class="card card-vertical">
                    <h3>Billing &amp; Shipping</h3>
                    <form action="checkout.php" method="post" class="form-field">
                        <?php csrf_field(); ?>
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>" placeholder="Full name" required>
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" placeholder="Street address" required>
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" placeholder="Phone number" required>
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
                        <p><?php echo htmlspecialchars($item['product_name']); ?> x<?php echo (int)$item['quantity']; ?> &mdash; Ksh <?php echo number_format($item['subtotal'], 2); ?></p>
                    <?php endforeach; ?>
                    <hr>
                    <p><strong>Total: Ksh <?php echo number_format($total, 2); ?></strong></p>
                    <p>Shipping: Free</p>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include "includes/footer.php"; ?>