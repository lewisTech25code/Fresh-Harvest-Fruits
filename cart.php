<?php
require_once "includes/db.php";
require_once "includes/csrf.php";

$conn = db_connect();

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = 'cart.php';
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify()) {

        $message = "Your session expired. Please try again.";

    } else {

        if (isset($_POST['update_cart']) && !empty($_POST['qty']) && is_array($_POST['qty'])) {

            foreach ($_POST['qty'] as $product_id => $quantity) {
                $product_id = intval($product_id);
                $quantity = max(0, intval($quantity));

                if ($quantity === 0) {
                    $stmt = mysqli_prepare($conn, "DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
                } else {
                    $stmt = mysqli_prepare($conn, "UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                    mysqli_stmt_bind_param($stmt, "iii", $quantity, $user_id, $product_id);
                }
                mysqli_stmt_execute($stmt);
            }

            header('Location: cart.php');
            exit;
        }

        if (isset($_POST['remove_item'])) {
            $product_id = intval($_POST['remove_item']);
            $stmt = mysqli_prepare($conn, "DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt);

            header('Location: cart.php');
            exit;
        }
    }
}

// Fetch this user's cart, joined with live product info (price, name)
$cart_items = [];
$total = 0;

$stmt = mysqli_prepare($conn,
    "SELECT ci.quantity, p.id, p.product_name, p.price
     FROM cart_items ci
     JOIN products p ON p.id = ci.product_id
     WHERE ci.user_id = ?
     ORDER BY p.product_name ASC"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Shopping Cart</span>
            <h2>Your selected fruits and juices</h2>
        </div>

        <?php if ($message): ?>
            <div class="form-error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if (empty($cart_items)): ?>
            <div class="card card-vertical">
                <h3>Your cart is empty.</h3>
                <p>Add fresh products from the shop to continue.</p>
                <a class="btn" href="shop.php">Browse Products</a>
            </div>
        <?php else: ?>
            <form method="post" action="cart.php" class="card card-vertical">
                <?php csrf_field(); ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td>Ksh <?php echo number_format($item['price'], 2); ?></td>
                                <td><input type="number" name="qty[<?php echo (int)$item['id']; ?>]" value="<?php echo (int)$item['quantity']; ?>" min="0" style="width:70px; padding:0.6rem; border-radius:14px; border:1px solid rgba(46,125,50,0.18);"></td>
                                <td>Ksh <?php echo number_format($item['subtotal'], 2); ?></td>
                                <td><button class="btn btn-secondary" type="submit" name="remove_item" value="<?php echo (int)$item['id']; ?>">Remove</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap: wrap; margin-top:1.5rem;">
                    <button class="btn btn-secondary" type="submit" name="update_cart">Update Cart</button>
                    <div style="text-align:right;">
                        <p><strong>Subtotal:</strong> Ksh <?php echo number_format($total, 2); ?></p>
                        <a class="btn" href="checkout.php">Proceed to Checkout</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php include "includes/footer.php"; ?>