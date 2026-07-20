<?php
require_once "includes/db.php";
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
$conn = db_connect();
$user = $_SESSION['user'];
$stmt = mysqli_prepare($conn, "SELECT id, order_number, total_amount, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, 'i', $user['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
include "includes/header.php";
include "includes/navbar.php";
?>
<main>
    <section>
        <div class="container section-title">
            <span>Orders</span>
            <h2>Your order history</h2>
        </div>
        <?php if (empty($orders)): ?>
            <div class="card card-vertical">
                <h3>No orders found yet.</h3>
                <p>Visit the shop to place your first order.</p>
                <a class="btn" href="shop.php">Shop Now</a>
            </div>
        <?php else: ?>
            <div class="card card-vertical">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo escape($order['order_number']); ?></td>
                                <td><?php echo escape(date('F j, Y', strtotime($order['created_at']))); ?></td>
                                <td><?php echo escape(ucfirst($order['status'])); ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php include "includes/footer.php"; ?>