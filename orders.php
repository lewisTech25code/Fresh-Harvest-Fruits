<?php
require_once "includes/db.php";

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db_connect();
$user_id = $_SESSION['user']['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        id,
        order_number,
        total,
        status,
        created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);

include "includes/header.php";
include "includes/navbar.php";
?>

<main>

<?php if (isset($_GET['success'])): ?>
<div class="container" style="margin-top:20px;">
    <div style="
        background:#d4edda;
        color:#155724;
        padding:15px;
        border-radius:8px;
        border:1px solid #c3e6cb;
        font-size:16px;
        font-weight:bold;
    ">
        ✅ Your order has been placed successfully!
    </div>
</div>
<?php endif; ?>

<section>
    <div class="container section-title">
        <span>Orders</span>
        <h2>Your Order History</h2>
    </div>

    <?php if (empty($orders)): ?>

        <div class="card card-vertical">
            <h3>No orders found yet.</h3>
            <p>You have not placed any orders.</p>
            <a class="btn" href="shop.php">Shop Now</a>
        </div>

    <?php else: ?>

        <div class="card card-vertical">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($orders as $order): ?>

                    <tr>
                        <td><?php echo escape($order['order_number']); ?></td>

                        <td>
                            <?php echo date('F j, Y', strtotime($order['created_at'])); ?>
                        </td>

                        <td>
                            <?php echo escape($order['status']); ?>
                        </td>

                        <td>
                            Ksh <?php echo number_format($order['total'], 2); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>

</main>

<?php include "includes/footer.php"; ?>