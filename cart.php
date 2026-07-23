<?php
require_once "includes/db.php";
session_start();
$conn = db_connect();
// Add product to cart
if (isset($_GET['id'])) {

    $id = (int)$_GET['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }

    header("Location: cart.php");
    exit;
}
$cart = $_SESSION['cart'] ?? [];
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart']) && !empty($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $product_id => $quantity) {
            $id = intval($product_id);
            $quantity = max(0, intval($quantity));
            if ($quantity === 0) {
                unset($cart[$id]);
            } else {
                $cart[$id] = $quantity;
            }
        }
        $_SESSION['cart'] = $cart;
        header('Location: cart.php');
        exit;
    }
    if (isset($_POST['remove_item'])) {
        $id = intval($_POST['remove_item']);
        unset($cart[$id]);
        $_SESSION['cart'] = $cart;
        header('Location: cart.php');
        exit;
    }
}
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
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Shopping Cart</span>
            <h2>Your selected fruits and juices</h2>
        </div>
        <?php if (empty($cart_items)): ?>
            <div class="card card-vertical">
                <h3>Your cart is empty.</h3>
                <p>Add fresh products from the shop to continue.</p>
                <a class="btn" href="shop.php">Browse Products</a>
            </div>
        <?php else: ?>
            <form method="post" action="cart.php" class="card card-vertical">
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
                                <td><?php echo escape($item['product_name']); ?></td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td><input type="number" name="qty[<?php echo escape($item['id']); ?>]" value="<?php echo escape($item['quantity']); ?>" min="0" style="width:70px; padding:0.6rem; border-radius:14px; border:1px solid rgba(46,125,50,0.18);"></td>
                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                <td><button class="btn btn-secondary" type="submit" name="remove_item" value="<?php echo escape($item['id']); ?>">Remove</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap: wrap; margin-top:1.5rem;">
                    <button class="btn btn-secondary" type="submit" name="update_cart">Update Cart</button>
                    <div style="text-align:right;">
                        <p><strong>Subtotal:</strong> $<?php echo number_format($total, 2); ?></p>
                        <a class="btn" href="checkout.php">Proceed to Checkout</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php include "includes/footer.php"; ?>