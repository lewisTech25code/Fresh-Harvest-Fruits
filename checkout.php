<?php
require_once "includes/db.php";

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db_connect();

$cart = $_SESSION['cart'] ?? [];
$cart_items = [];
$total = 0;

// Get cart products
if (!empty($cart)) {

    $ids = implode(",", array_map("intval", array_keys($cart)));

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");

    while ($product = mysqli_fetch_assoc($result)) {

        $qty = $cart[$product['id']];

        $product['quantity'] = $qty;
        $product['subtotal'] = $qty * $product['price'];

        $total += $product['subtotal'];

        $cart_items[] = $product;
    }
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($cart_items)) {

    $fullname = trim($_POST['fullname']);
    $address  = trim($_POST['address']);
    $phone    = trim($_POST['phone']);
    $payment  = trim($_POST['payment']);

    if ($fullname == "" || $address == "" || $phone == "") {

        $message = "Please fill in all required fields.";

    } else {

        $user_id = $_SESSION['user']['id'];

        $order_number = "FH-" . date("YmdHis");

        $status = "Pending";

        // Save Order
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO orders
            (user_id, order_number, total, status, created_at)
            VALUES (?, ?, ?, ?, NOW())"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isds",
            $user_id,
            $order_number,
            $total,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {

            $order_id = mysqli_insert_id($conn);

            // Save Order Items
            foreach ($cart_items as $item) {

                $stmt2 = mysqli_prepare(
                    $conn,
                    "INSERT INTO order_items
                    (order_id, product_id, quantity, price)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt2,
                    "iiid",
                    $order_id,
                    $item['id'],
                    $item['quantity'],
                    $item['price']
                );

                mysqli_stmt_execute($stmt2);
            }

            // Clear cart
            unset($_SESSION['cart']);

            header("Location: orders.php?success=1");
            exit;

        } else {

            $message = "Error placing order: " . mysqli_error($conn);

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
<h2>Complete your Order</h2>
</div>

<?php if(empty($cart_items)): ?>

<div class="card card-vertical">

<h3>Your cart is empty.</h3>

<p>Add products before checking out.</p>

<a class="btn" href="shop.php">Browse Products</a>

</div>

<?php else: ?>

<?php if($message!=""): ?>

<div style="
background:#fff3cd;
color:#856404;
padding:15px;
border-radius:8px;
margin-bottom:20px;
">

<?php echo $message; ?>

</div>

<?php endif; ?>

<div class="grid grid-2">

<div class="card card-vertical">

<h3>Billing Details</h3>

<form method="POST">

<label>Full Name</label>

<input
type="text"
name="fullname"
required
>

<label>Address</label>

<input
type="text"
name="address"
required
>

<label>Phone</label>

<input
type="text"
name="phone"
required
>

<label>Payment Method</label>

<select name="payment">

<option>Credit Card</option>

<option>Mobile Payment</option>

<option>Cash on Delivery</option>

</select>

<br><br>

<button class="btn" type="submit">

Place Order

</button>

</form>

</div>

<div class="card card-vertical">

<h3>Order Summary</h3>

<?php foreach($cart_items as $item): ?>

<p>

<strong>

<?php echo escape($item['product_name']); ?>

</strong>

× <?php echo $item['quantity']; ?>

-

Ksh <?php echo number_format($item['subtotal'],2); ?>

</p>

<?php endforeach; ?>

<hr>

<h3>

Total: Ksh <?php echo number_format($total,2); ?>

</h3>

<p>Shipping: Free</p>

</div>

</div>

<?php endif; ?>

</section>

</main>

<?php include "includes/footer.php"; ?>